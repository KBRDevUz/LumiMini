from fastapi.testclient import TestClient
from lumi_inference.main import app, engine

client = TestClient(app)
TOKEN = "test-token-that-is-at-least-32-characters-long"

def test_health_reports_model_readiness(monkeypatch):
    monkeypatch.setattr(engine, "is_configured", lambda: False)
    response = client.get("/health")
    assert response.status_code == 200
    assert response.json()["status"] == "not_ready"

def test_generation_requires_authentication(monkeypatch):
    monkeypatch.setenv("LUMI_INFERENCE_TOKEN", TOKEN)
    response = client.post("/v1/generate", json={"messages": [{"role": "user", "content": "Hello"}]})
    assert response.status_code == 401

def test_generation_returns_engine_answer(monkeypatch):
    monkeypatch.setenv("LUMI_INFERENCE_TOKEN", TOKEN)
    monkeypatch.setattr(engine, "is_configured", lambda: True)
    monkeypatch.setattr(engine, "generate", lambda messages: "Hello! I am Lumi Mini.")
    response = client.post("/v1/generate", headers={"Authorization": f"Bearer {TOKEN}"},
        json={"messages": [{"role": "user", "content": "Hello"}]})
    assert response.status_code == 200
    assert response.json()["response"] == "Hello! I am Lumi Mini."
    assert response.json()["model"] == "local-gguf"

def test_generation_refuses_without_model(monkeypatch):
    monkeypatch.setenv("LUMI_INFERENCE_TOKEN", TOKEN)
    monkeypatch.setattr(engine, "is_configured", lambda: False)
    response = client.post("/v1/generate", headers={"Authorization": f"Bearer {TOKEN}"},
        json={"messages": [{"role": "user", "content": "Explain gravity"}]})
    assert response.status_code == 503
