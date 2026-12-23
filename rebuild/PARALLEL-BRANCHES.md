# Parallel AI-agent branch coordination

Repository: https://github.com/KBRDevUz/LumiMini  
Checked: 2026-12-23

Multiple branches currently contain overlapping inference work. Do not merge all of them independently: they are alternative/partial implementations, and several edit the same PHP files.

## Branch inventory

| Branch / PR | Purpose | Verified CI | Important distinction |
|---|---|---|---|
| `feature/real-inference-phase2` / [PR #3](https://github.com/KBRDevUz/LumiMini/pull/3) | PHP ChatModel adapter that calls a self-hosted llama.cpp OpenAI-compatible endpoint; GGUF deployment guide | PHP 8.2, PHPUnit 11.5.58: 14 tests / 32 assertions passed; one live Qwen GGUF inference returned `42` through PHP API | This branch uses direct PHP → llama.cpp HTTP. |
| `feat/python-inference-v1` / [PR #2](https://github.com/KBRDevUz/LumiMini/pull/2) | FastAPI service using `llama-cpp-python` to load a local GGUF model; PHP PythonInferenceProvider | PHP: 6 tests / 12 assertions; Python: 4 passed | This branch follows the spec's PHP → Python FastAPI → llama.cpp binding architecture. |
| `feature/real-inference-provider` / [PR #4](https://github.com/KBRDevUz/LumiMini/pull/4) | Alternative generic PHP OpenAI-compatible adapter and work log | PHP 8.2, PHPUnit 11.5.58: 11 tests / 24 assertions passed | Overlaps with PR #3's PHP adapter. Compare before merging; do not duplicate both adapters without a reason. |
| `rebuild/real-inference-handoff` / [PR #5](https://github.com/KBRDevUz/LumiMini/pull/5) | Documentation-only handoff and test plan | PHP workflow passed | Based on the PHP adapter work; overlaps with the `rebuild/` docs in PR #3. |

All listed tests are automated tests with fake model/HTTP behavior. None of these CI results proves a live model generated an answer.

## Recommended integration decision

The master specification says PHP owns the application and FastAPI is used for separately deployed Python services. If that requirement remains mandatory, use PR #2's FastAPI + local GGUF runtime as the actual model host, but review and harden its PHP service client (response-size bound, redirects disabled, status handling), message-count limits, model readiness semantics, and deployment instructions before merging.

PR #3 provides an alternative with fewer moving parts: PHP calls llama.cpp server directly using the OpenAI-compatible chat-completions protocol. It does not require Python in the inference path. This is still self-hosted if the model weights and llama.cpp process run on infrastructure controlled by the project; the HTTP protocol name does not mean a hosted OpenAI provider is required.

PR #4 is another overlapping PHP adapter implementation. Select one PHP adapter contract and consolidate rather than merging two duplicate clients.

Do not make the decision silently. Record the chosen topology in the main README and remove/deprecate unused duplicate code only after the project owner approves the architecture.

## Mandatory shared rules

1. Keep PHP as the primary application runtime.
2. Keep model weights and inference outside the 2.5 GB / 5 GB shared-hosting account.
3. Do not commit GGUF files, secrets, bearer tokens, or user conversations.
4. A fake engine test is not a live model test.
5. Never claim AI is working until a non-trivial prompt returns real model text through the public PHP `POST /v1/chat` endpoint with a model-backed response mode.
6. Verify a multi-turn follow-up and an inference-outage 503.
7. Check GitHub repository visibility before putting any secret in repository settings or files.

## Repository visibility

At the time of this check, GitHub repository metadata reports `KBRDevUz/LumiMini` as **public**. Some branch documentation describes it as private; that description is inaccurate unless the owner changes repository visibility in GitHub Settings. Never store secrets in this repository. No visibility setting was changed by this work.
