# Handoff instructions for the next AI/developer

You are continuing Lumi Mini. Read this folder and the existing project specification before changing source code.

## Non-negotiable facts

1. The core is PHP-first and requires PHP 8.2+ with PDO SQLite.
2. The current model interface is `LumiMini\\Cognitive\\ChatModel`.
3. The current HTTP adapter is `OpenAiCompatibleChatModel`.
4. The adapter expects an OpenAI-compatible `POST /chat/completions` endpoint.
5. The PHP app is not itself a trained neural model and does not include model weights.
6. Without inference configuration, the orchestrator intentionally returns rule-based fallback text.
7. `mode=model` is the expected signal for a model-generated response; `mode=rule_based` is not a successful neural-inference test.
8. Do not state that tests passed unless you ran them and have the actual output.

## Work order

1. Inspect the full current branch and git history before editing. Do not overwrite work from another branch.
2. Run the existing tests and record exact results.
3. Inspect the HTTP transport, inference exception, config validation, API error mapping and all inference tests.
4. Add or repair deterministic adapter unit tests using a fake HTTP transport.
5. Ensure provider failures do not silently fall back to a canned answer while reporting success.
6. Add a reproducible local inference setup or a documented compatible endpoint. Keep model runtime separate from PHP.
7. Run a real end-to-end question against the configured model. Verify the returned text, not just HTTP 200.
8. Test multi-turn history and cross-user isolation.
9. Update this folder with changed files, commands, output, known gaps and exact next task.
10. Commit small, reviewable changes. Never commit secrets, downloaded model weights, SQLite data or generated caches.

## Coding rules

- Keep PHP as the API/orchestration layer unless the project specification explicitly approves a change.
- Any Python component must be a separate service with a documented HTTP contract, health endpoint, timeouts and bounded request/response sizes.
- Do not add a large ML dependency to PHP.
- Do not claim tokenizer, GGUF, llama.cpp, Hugging Face, or Python components exist unless they are actually present and verified.
- Validate all external input and all model output.
- Treat user content and retrieved conversation history as untrusted data; system policy must remain separate.
- Never execute arbitrary shell commands, user-provided code, or model-generated commands.
- Keep credentials in environment/secret storage. Never put secrets in docs, commits, logs or test fixtures.
- Keep API responses generic on internal failures; detailed diagnostics belong in protected logs.
- Preserve explicit `mode` reporting so rule-based and model-generated responses cannot be confused.

## Required change log format

For every implementation step record:
- Date and branch.
- Files added/changed.
- Exact behavior added or fixed.
- Tests/commands run and their exit status.
- Live model test details (redacted).
- Known limitations.
- Next concrete task.

## Current next task

Inspect and test the existing adapter stack end-to-end. If no compatible model server is available, implement a separately deployable inference service and provide a reproducible setup. Do not declare completion until [TEST_PLAN.md](TEST_PLAN.md) passes.
