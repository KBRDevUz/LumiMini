# Current rebuild status

Date: 2026-12-23  
Branch: `feature/real-inference-phase2`  
Verified code commit: `3581a69ed82b576af636d4b5ebb5fd58bb617937`

## Completed in code

- [x] Add a provider-neutral chat model interface.
- [x] Add an OpenAI-compatible model adapter for self-hosted llama.cpp-compatible servers.
- [x] Add native PHP stream transport without requiring cURL.
- [x] Bound inference response reads to 64 KiB plus one byte.
- [x] Disable redirects and verify TLS peer/name for HTTPS.
- [x] Add environment-driven model URL, model ID, optional API key, timeout, and system prompt.
- [x] Require inference URL and model ID to be configured together.
- [x] Pass previous conversation messages into model orchestration.
- [x] Mark genuine model responses as `mode: model`.
- [x] Keep unconfigured deterministic responses labelled `rule_based`.
- [x] Return `503 inference_unavailable` if configured inference fails.
- [x] Reject failed, empty, malformed, and oversized model responses.
- [x] Add adapter, orchestration, API outage, and validation tests.
- [x] Document self-hosted llama.cpp/GGUF deployment.
- [x] Create handoff, strict agent rules, and parallel-branch coordination notes.

## CI

**Latest code test run passed.**
- Workflow: [GitHub Actions run 51327884136](https://github.com/KBRDevUz/LumiMini/actions/runs/51327884136)
- Commit: `3581a69ed82b576af636d4b5ebb5fd58bb617937`
- Runtime: PHP 8.2.37
- PHPUnit: 11.5.58
- Result: **14 tests, 32 assertions — PASS**

This run tests the PHP adapter with fake HTTP transport and a fake model failure. It does not contact a live model.

## Parallel branches found

- [PR #2 — FastAPI + llama-cpp-python local GGUF service](https://github.com/KBRDevUz/LumiMini/pull/2): PHP 6 tests / 12 assertions and Python 4 tests passed.
- [PR #3 — this direct PHP-to-llama.cpp adapter](https://github.com/KBRDevUz/LumiMini/pull/3): 14 tests / 32 assertions passed.
- [PR #4 — alternate PHP OpenAI-compatible provider](https://github.com/KBRDevUz/LumiMini/pull/4): 11 tests / 24 assertions passed.
- [PR #5 — documentation-only handoff](https://github.com/KBRDevUz/LumiMini/pull/5).

Read [PARALLEL-BRANCHES.md](PARALLEL-BRANCHES.md) before merging. These branches overlap; do not merge all four without reconciling duplicate PHP adapters and configuration names.

## Still pending

- [ ] Owner selects one inference topology: PHP → native llama.cpp server, or PHP → Python FastAPI → llama-cpp-python.
- [ ] Select a GGUF model and verify its license, quantization, size, and language quality.
- [ ] Deploy the inference runtime on a separate host with sufficient RAM/VRAM.
- [ ] Configure private endpoint and credentials in hosting environment.
- [ ] Verify live generated answer through authenticated `POST /v1/chat`.
- [ ] Verify multi-turn context with live model.
- [ ] Verify inference outage returns 503.
- [ ] Record actual live test result.

## Truthful status

Lumi Mini now has a tested PHP model-inference adapter and self-hosting instructions. It does not yet have a selected/deployed GGUF model or live inference endpoint. Do not call the project fully AI-functional until the live checks pass.
