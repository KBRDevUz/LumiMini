# Current rebuild status

Date: 2026-12-23  
Branch: `feature/real-inference-phase2`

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
- [x] Add a live inference smoke workflow using a real GGUF model.
- [x] Record first real model answer through the PHP API: `42`.
- [x] Document self-hosted llama.cpp/GGUF deployment.
- [x] Create handoff, strict agent rules, and parallel-branch coordination notes.

## CI and live inference evidence

**PHP unit tests**
- [GitHub Actions run 51327884136](https://github.com/KBRDevUz/LumiMini/actions/runs/51327884136)
- PHP 8.2.37 / PHPUnit 11.5.58
- **14 tests, 32 assertions — PASS**

**Real model inference**
- [GitHub Actions run 51328189282](https://github.com/KBRDevUz/LumiMini/actions/runs/51328189282)
- Runtime: official llama.cpp server Docker image.
- Model: `Qwen/Qwen2.5-1.5B-Instruct-GGUF:Q4_K_M`.
- Prompt: `What is 19 + 23? Reply with only the number.`
- PHP API returned `mode: model`.
- Actual model response: **42**.
- **PASS — real GGUF inference, not a mock.**

The model ran on an ephemeral GitHub Actions runner. This proves the PHP adapter can talk to a real self-hosted model server; it does not prove the user's production host has been configured.

## Parallel branches found

- [PR #2 — FastAPI + llama-cpp-python local GGUF service](https://github.com/KBRDevUz/LumiMini/pull/2): PHP 6 tests / 12 assertions and Python 4 tests passed; no live model test recorded.
- [PR #3 — this direct PHP-to-llama.cpp adapter](https://github.com/KBRDevUz/LumiMini/pull/3): 14 tests / 32 assertions and one live model test passed.
- [PR #4 — alternate PHP OpenAI-compatible provider](https://github.com/KBRDevUz/LumiMini/pull/4): 11 tests / 24 assertions passed; no live model test recorded.
- [PR #5 — documentation-only handoff](https://github.com/KBRDevUz/LumiMini/pull/5).

Read [PARALLEL-BRANCHES.md](PARALLEL-BRANCHES.md) before merging. These branches overlap; do not merge all four without reconciling duplicate PHP adapters and configuration names.

## Still pending

- [ ] Confirm the new multi-turn live smoke test passes (same conversation ID; follow-up should recall 42).
- [ ] Owner selects one inference topology: PHP → native llama.cpp server, or PHP → Python FastAPI → llama-cpp-python.
- [ ] Select the production GGUF model and verify its license, quantization, size, and Uzbek-language quality.
- [ ] Deploy the inference runtime on a separate host with sufficient RAM/VRAM.
- [ ] Configure private endpoint and credentials in hosting environment.
- [ ] Verify live generated answer through the production authenticated `POST /v1/chat`.
- [ ] Verify inference outage returns 503 in deployment.
- [ ] Record actual production live test result.

## Truthful status

Lumi Mini has now generated a real answer from a self-hosted GGUF model through its PHP API in GitHub Actions. Production inference is not yet deployed. The current Qwen base weights are not trained by Lumi; a future Lumi-owned fine-tune/training effort is separate.
