# Current rebuild status

Date: 2026-12-23  
Branch: `feature/real-inference-phase2`  
Latest commit: `a1dc362257c4812b301e998c5d9506f3a104de78`

## Completed in code

- [x] Add a provider-neutral chat model interface.
- [x] Add an OpenAI-compatible model adapter for self-hosted llama.cpp-compatible servers.
- [x] Add native PHP stream transport without requiring cURL.
- [x] Add environment-driven model URL, model ID, optional API key, timeout, and system prompt.
- [x] Pass previous conversation messages into model orchestration.
- [x] Mark genuine model responses as `mode: model`.
- [x] Keep unconfigured deterministic responses labelled `rule_based`.
- [x] Return `503 inference_unavailable` if configured inference fails.
- [x] Validate inference endpoint URL and malformed/empty response payloads.
- [x] Add mocked adapter and orchestration tests.
- [x] Document self-hosted llama.cpp/GGUF deployment.
- [x] Create handoff, strict agent rules, and parallel-branch coordination notes.

## CI

**Latest branch run passed.**
- Workflow: [GitHub Actions run 51327372569](https://github.com/KBRDevUz/LumiMini/actions/runs/51327372569)
- Runtime: PHP 8.2.37
- PHPUnit: 11.5.58
- Result: **12 tests, 29 assertions — PASS**

This run tests the PHP adapter with fake HTTP transport. It does not contact a live model.

## Parallel branches found

- [PR #2 — FastAPI + llama-cpp-python local GGUF service](https://github.com/KBRDevUz/LumiMini/pull/2)
- [PR #3 — this direct PHP-to-llama.cpp adapter](https://github.com/KBRDevUz/LumiMini/pull/3)
- [PR #4 — alternate PHP OpenAI-compatible provider](https://github.com/KBRDevUz/LumiMini/pull/4)
- [PR #5 — documentation-only handoff](https://github.com/KBRDevUz/LumiMini/pull/5)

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
