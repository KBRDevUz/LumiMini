# Current rebuild status

Date: 2026-12-23  
Branch: `feature/real-inference-phase2`

## Completed in code

- [x] Add a provider-neutral chat model interface.
- [x] Add an OpenAI-compatible HTTP inference adapter.
- [x] Add native PHP stream transport without requiring cURL.
- [x] Add environment-driven model URL, model ID, optional API key, timeout, and system prompt.
- [x] Pass previous conversation messages into model orchestration.
- [x] Mark genuine model responses as `mode: model`.
- [x] Keep unconfigured deterministic responses labelled `rule_based`.
- [x] Return `503 inference_unavailable` if configured inference fails.
- [x] Add mocked adapter and orchestration tests.
- [x] Document inference setup and agent handoff.

## Still pending

- [ ] Confirm GitHub Actions is green on this branch.
- [ ] Review full diff for syntax, type, and integration defects.
- [ ] Deploy a real model server and select a model.
- [ ] Configure private endpoint and credentials in hosting environment.
- [ ] Verify live generated answer through authenticated `POST /v1/chat`.
- [ ] Verify multi-turn context with live model.
- [ ] Verify inference outage returns 503.
- [ ] Record actual live test result and CI run link here.

## Truthful status

The code has a model adapter, but a live model has not yet been configured. Do not call the project fully AI-functional until the pending live checks pass.
