# Handoff instructions for the next AI/developer

You are continuing Lumi Mini. Before editing, read `rebuild/README.md`, `PROJECT_STATUS.md`, `WORKSPACE_MAP.md`, `AGENT_TASKS.md`, and `TEST_PLAN.md`.

## Where the current coordinator is working

The current coordinator is ChatGPT in a remote tool environment, editing the repository through the GitHub API on `rebuild/real-inference-handoff`. It is not running on the user's Windows PC, has no attached local checkout, no GPU/model weights and no configured inference endpoint. Other agents' locations are unknown; do not assume or invent them. Every agent must report its environment, branch and task in `WORKSPACE_MAP.md`.

## Non-negotiable facts

1. Core is PHP-first and requires PHP 8.2+ with PDO SQLite.
2. Model interface: `LumiMini\\Cognitive\\ChatModel`.
3. HTTP adapter: `OpenAiCompatibleChatModel`.
4. Adapter expects OpenAI-compatible `POST /chat/completions`.
5. PHP app is not itself a trained neural model and does not include model weights.
6. Without inference configuration, orchestrator intentionally returns deterministic rule-based replies.
7. `mode=model` is the signal for model-generated text; `mode=rule_based` is not a successful neural-inference test.
8. Never state tests passed unless they were run and actual output inspected.
9. Existing adapter mock tests do not prove a real endpoint is available.

## Current CI finding

The first GitHub Actions run installed Composer dependencies successfully but failed the PHP syntax step because the namespace in `StreamHttpTransport.php` had been written with an extra backslash. That defect was corrected in commit `a3f870ecdf4410a9744d407cb811f6ca49996447`. The corrected commit's workflow result has not yet been observed; check GitHub Actions before proceeding. Do not mark CI green based only on the correction.

## Work order

1. Inspect the full branch and git history before editing.
2. Check the latest CI run and logs.
3. Run tests and record exact results.
4. Inspect transport, inference exception, config validation, API error mapping and inference tests.
5. Add deterministic adapter unit tests using a fake HTTP transport.
6. Ensure provider failures never silently fall back to canned text while reporting success.
7. Add a reproducible local inference setup or document the compatible endpoint.
8. Run a real end-to-end question against the configured model. Verify the returned text, not just HTTP 200.
9. Test multi-turn history and cross-user isolation.
10. Update this folder with changed files, commands, output, gaps and exact next task.
11. Use a separate branch for separate agents; do not edit the same files concurrently.

## Coding rules

- Keep PHP as API/orchestration layer unless project specification approves a change.
- Any Python component must be a separate service with documented HTTP contract, health/readiness endpoint, timeouts and bounded request/response sizes.
- Do not add a large ML dependency to PHP.
- Do not claim tokenizer, GGUF, llama.cpp, Hugging Face, Python server or model weights exist unless present and verified.
- Validate all external input and model output.
- Treat user content/history as untrusted; keep system policy separate.
- Never execute arbitrary shell commands, user-provided code or model-generated commands.
- Keep credentials in environment/secret storage, never docs, commits, logs or fixtures.
- Keep API errors generic; detailed diagnostics belong in protected logs.
- Preserve explicit `mode` reporting.

## Required report for every agent

Agent/model, work environment, repository/branch, starting commit, assigned task, changed files, exact commands and exit codes, test output, live inference evidence (if any), blockers, help needed and next action.

## Current next task

Check the corrected commit's GitHub Actions result. Then fix any CI failures. The largest product blocker remains the absence of a configured inference endpoint and model ID. Do not declare completion until [TEST_PLAN.md](TEST_PLAN.md) passes.
