# Current rebuild status

Date: 2026-12-23  
Branch: `feature/real-inference-phase2`

## Completed in code

- [x] Add a provider-neutral chat model interface.
- [x] Add an OpenAI-compatible model adapter.
- [x] Add native PHP stream transport without requiring cURL.
- [x] Add environment-driven model URL, model ID, optional API key, timeout, and system prompt.
- [x] Pass previous conversation messages into model orchestration.
- [x] Mark genuine model responses as `mode: model`.
- [x] Keep unconfigured deterministic responses labelled `rule_based`.
- [x] Return `503 inference_unavailable` if configured inference fails.
- [x] Validate inference endpoint URL and malformed/empty response payloads.
- [x] Add mocked adapter and orchestration tests.
- [x] Document self-hosted llama.cpp/GGUF deployment.
- [x] Create handoff and strict rules for future AI agents.

## CI history

- [x] First feature-branch run passed: PHPUnit 11.5.58, 11 tests, 28 assertions.
- [ ] Confirm the latest run after URL validation, malformed-payload coverage, and self-hosted deployment documentation.

## Still pending

- [ ] Select a GGUF model and verify its license, quantization, size, and language quality.
- [ ] Deploy llama.cpp on a separate inference host with sufficient RAM/VRAM.
- [ ] Configure private endpoint and credentials in hosting environment.
- [ ] Verify live generated answer through authenticated `POST /v1/chat`.
- [ ] Verify multi-turn context with live model.
- [ ] Verify inference outage returns 503.
- [ ] Record actual live test result and latest CI run link here.

## Truthful status

Lumi Mini now has a PHP model-inference adapter and self-hosting instructions. It does not yet have a selected/deployed GGUF model or live inference endpoint. Do not call the project fully AI-functional until the live checks pass.
