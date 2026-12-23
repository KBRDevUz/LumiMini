# Project owner guide — what you can do yourself

You do not need to code every part personally. The most useful help is to provide a working inference endpoint or choose where it should run.

## Option A — existing compatible endpoint
1. Confirm it supports `POST /v1/chat/completions` (or report its exact URL convention).
2. Identify the exact model ID.
3. Configure privately on the PHP server: `LUMI_INFERENCE_BASE_URL`, `LUMI_INFERENCE_MODEL`, and `LUMI_INFERENCE_API_KEY` only if required.
4. Never put keys in GitHub files, issues, commits, screenshots or chat.
5. Run the acceptance test in `TEST_PLAN.md`.

## Option B — your own computer
Useful for development, but your computer must stay on and reachable. If PHP is hosted elsewhere, localhost on the PHP host is not your PC. Use same-machine deployment or a private secure tunnel. Never expose an unauthenticated model server to the public internet.

Before choosing a model, check CPU, RAM, GPU and VRAM. Do not download a large model without checking hardware and license.

## Option C — ask another AI to take one task
Give it the repository URL and branch `rebuild/real-inference-handoff`. Ask it to read `README.md`, `AI_HANDOFF.md`, `WORKSPACE_MAP.md`, and `AGENT_TASKS.md); accept exactly one task; work on a separate branch; then report environment, commit SHA, changed files, commands, test output and blockers.

Do not ask two agents to rewrite the same files at once.

## What the coordinator can continue without you
Mock-based adapter tests, error handling, history/isolation tests, PHP compatibility review, CI and documentation do not require model weights.

## What needs your input
A real neural answer cannot be tested until a reachable endpoint and model ID exist. If self-hosting is desired, hardware/hosting constraints must be known first. Do not send API keys to chat; configure them as server secrets.

## Handoff report template

```text
Agent/model:
Where I am running:
Repository + branch:
Starting commit:
Task accepted:
Files changed:
Commands run:
Test results (include exit codes):
Live inference performed? (yes/no; evidence):
Blockers:
Help needed from:
Next action:
```
