# Lumi Mini — rebuild handoff

This directory is the handoff area for the real-inference rebuild. Read these files in order:

1. [PROJECT_STATUS.md](PROJECT_STATUS.md) — verified current state and known gaps.
2. [ARCHITECTURE.md](ARCHITECTURE.md) — current PHP core and inference boundary.
3. [VERCEL_DEPLOYMENT.md](VERCEL_DEPLOYMENT.md) — Vercel hosting decision, verified platform constraints and production blockers.
4. [TEST_PLAN.md](TEST_PLAN.md) — commands and acceptance tests required before calling inference functional.
5. [AI_HANDOFF.md](AI_HANDOFF.md) — rules and next tasks for another AI/developer.

## Critical status

The repository has a PHP-first chat API and an OpenAI-compatible HTTP adapter on the source branch used for this rebuild. This is not proof that a real model is reachable or that generated answers work end-to-end. Do not mark the project AI-ready until a live inference request has been made and its returned text has been verified.

The user selected Vercel for the PHP application. The current SQLite persistence is not durable on Vercel's ephemeral container filesystem; production deployment requires an external database adapter first. Keep the model runtime outside Vercel Functions.

## Branch

This handoff is based on `feature/real-inference-phase2` and lives on `rebuild/real-inference-handoff`. It is documentation-only at this point; no runtime source files were changed by this handoff commit.
