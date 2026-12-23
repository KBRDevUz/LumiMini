# Workspaces and agent coordination

Last updated: 2026-12-23

## Current coordinator: ChatGPT (this work session)

- Work location: ChatGPT-hosted remote tool environment, not the user's Windows PC.
- Repository access: GitHub connector/API. Changes are committed directly to `rebuild/real-inference-handoff`.
- Local checkout: none is currently attached to this session.
- Local shell access to the user's machine: none.
- Inference server access: none configured or supplied.
- GPU/model weights: no GPU runtime or model weights are attached to this session.
- Can do: inspect repository files through GitHub, edit files and docs on the rebuild branch, add CI configuration, inspect GitHub workflow results when available.
- Cannot claim: code ran on the user's PC, another AI's environment was inspected, or a real model inference call succeeded without a configured endpoint.

## Other AI agents

No other agent's active workspace, runtime, or current task has been independently verified. Do not invent agent names, locations, completed tasks, or test results.

Every additional agent must report its environment before substantial work:

| Agent / model | Work environment | Branch / workspace | Assigned task | Status | Needs help from |
|---|---|---|---|---|---|
| ChatGPT (current session) | ChatGPT remote tools + GitHub API; no user-PC shell or model server | `rebuild/real-inference-handoff` | PHP core review, bounded HTTP transport, CI and handoff docs | In progress; live inference blocked | Project owner must provide/configure reachable inference endpoint, or assign a server-capable agent |
| Other agents | Not reported | Not reported | Unassigned | Unknown | Must report environment and evidence |

## Who needs help now?

- **ChatGPT coordinator:** needs a real OpenAI-compatible inference endpoint and model ID to run live inference. A separate agent with access to a GPU/server could deploy this endpoint.
- **PHP/core agent:** can proceed independently with adapter unit tests, API error handling, context/history tests and PHP compatibility. It does not need model weights for mock-based tests.
- **Inference/runtime agent:** needed only if self-hosting weights is chosen. Must report hardware (CPU/GPU, RAM/VRAM, OS), runtime, model license, format and serving API before recommending a model.
- **Project owner:** choose where the model should run and configure endpoint secrets safely. Never paste API keys into chat or commit them.

## Agent coordination rules

1. One agent owns one task at a time.
2. Read `rebuild/README.md`, `AI_HANDOFF.md`, and this file first.
3. Use a separate branch and record starting commit SHA.
4. Do not edit the same file concurrently.
5. Report commit SHA, changed paths, commands, exit codes, test output and remaining risks.
6. Coordinator reviews diffs before merging.
7. Never share API keys, private prompts, user data or database contents in commits.

## Evidence standard

A file existing is not proof it works. A mock test is not live inference. HTTP 200 from `/health` is not proof that the model is loaded. A model is operational only after a novel prompt returns a meaningful generated answer with `mode=model`.
