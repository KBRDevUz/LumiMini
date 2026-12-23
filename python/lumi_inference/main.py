from __future__ import annotations
import hmac
import os
from typing import Literal
from fastapi import Depends, FastAPI, Header, HTTPException
from pydantic import BaseModel, Field
from .engine import LlamaCppEngine, ModelNotConfigured

app = FastAPI(title="Lumi Mini Inference", version="0.1.0")
engine = LlamaCppEngine()
SYSTEM_PROMPT = ("You are Lumi Mini, an independent conversational language model interface. "
"Answer the user's actual question clearly and honestly. Do not claim tools, memory, or abilities "
"that are not present. If uncertain, say so. Use the conversation context.")

class Message(BaseModel):
    role: Literal["user", "assistant"]
    content: str = Field(min_length=1, max_length=12000)

class GenerateRequest(BaseModel):
    messages: list[Message] = Field(min_length=1, max_length=32)

class GenerateResponse(BaseModel):
    response: str
    model: str

def require_service_token(authorization: str | None = Header(default=None)) -> None:
    expected = os.getenv("LUMI_INFERENCE_TOKEN", "")
    if len(expected) < 32:
        raise HTTPException(status_code=503, detail="Inference authentication is not configured.")
    supplied = authorization.removeprefix("Bearer ").strip() if authorization else ""
    if not hmac.compare_digest(supplied, expected):
        raise HTTPException(status_code=401, detail="Unauthorized")

@app.get("/health")
def health() -> dict[str, object]:
    ready = engine.is_configured()
    return {"status": "ok" if ready else "not_ready", "engine": "llama.cpp", "model_configured": ready}

@app.post("/v1/generate", response_model=GenerateResponse, dependencies=[Depends(require_service_token)])
def generate(request: GenerateRequest) -> GenerateResponse:
    if not engine.is_configured():
        raise HTTPException(status_code=503, detail="No local GGUF model is configured.")
    messages = [{"role": "system", "content": SYSTEM_PROMPT}]
    messages.extend(item.model_dump() for item in request.messages)
    try:
        answer = engine.generate(messages)
    except ModelNotConfigured as exc:
        raise HTTPException(status_code=503, detail=str(exc)) from exc
    except Exception as exc:
        raise HTTPException(status_code=502, detail="Model inference failed.") from exc
    return GenerateResponse(response=answer, model="local-gguf")
