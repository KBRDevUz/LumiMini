# Lumi Mini — rebuild handoff

This directory is the handoff area for the real-inference rebuild. Read these files in order:

1. [PROJECT_STATUS.md](PROJECT_STATUS.md) — verified current state and known gaps.
2. [WORKSPACE_MAP.md](WORKSPACE_MAP.md) — where the current coordinator works, which environments are unknown, and how agents coordinate.
3. [AGENT_TASKS.md](AGENT_TASKS.md) — scoped tasks, owners and blockers for other AI agents.
4. [OWNER_GUIDE.md](OWNER_GUIDE.md) — what the project owner can do independently and how to delegate.
5. [ARCHITECTURE.md](ARCHITECTURE.md) — current PHP core and inference boundary.
6. [TEST_PLAN.md](TEST_PLAN.md) — commands and acceptance tests required before calling inference functional.
7. [TEST_LOG.md](TEST_LOG.md) — actual CI runs, syntax checks and pending verification.
8. [LIVE_INFERENCE_SMOKE.md](LIVE_INFERENCE_SMOKE.md) — how to run the real HTTP model acceptance probe.
9. [VERCEL_DEPLOYMENT.md](VERCEL_DEPLOYMENT.md) — Vercel container, PostgreSQL and environment setup.
10. [CHANGES.md](CHANGES.md) — implementation and validation log.
11. [AI_HANDOFF.md](AI_HANDOFF.md) — rules and next tasks for another AI/developer.

## Where this work is happening

The current coordinator is ChatGPT using remote tools and the GitHub API. It is not running on the user's Windows PC and has no attached local checkout, GPU, model weights, or inference endpoint. Other agents' environments are unknown until they report them. See [WORKSPACE_MAP.md](WORKSPACE_MAP.md).

## Critical status

The repository has a PHP-first chat API and an OpenAI-compatible HTTP adapter. This is not proof that a real model is reachable or that generated answers work end-to-end. The live smoke probe is available, but it has not passed against a real endpoint. Do not mark the project AI-ready until a live inference request has been made and its returned text has been verified.

## Branch

This handoff lives on `rebuild/real-inference-handoff`, based on `feature/real-inference-phase2`. Runtime source changes are kept small and separately documented. Do not merge into `main` until CI and review pass.
