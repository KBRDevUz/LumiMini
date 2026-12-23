# Agent task board

This is a task board, not a claim that agents are already working. An agent must accept a task and report its branch/workspace before work is considered assigned.

## P0 — unblock real inference
**Owner:** project owner / inference-runtime agent. **Status:** BLOCKED — no endpoint configured.

Choose local computer, remote server, or existing compatible provider. Report hardware/hosting limits, endpoint contract, model identifier and auth type (never disclose the secret). Confirm OpenAI-compatible `POST /chat/completions`.

Deliverable: reachable endpoint and one redacted successful live inference test.

## P1 — PHP core and tests
**Owner:** PHP agent (unassigned). **Status:** OPEN — can proceed without a live model.

Review `ApiKernel`, `Orchestrator`, `Config`, `OpenAiCompatibleChatModel`, and `StreamHttpTransport`. Add tests for invalid/oversized JSON, authentication, per-user isolation, history order, model exceptions and output validation. Test status parsing, timeout and bounded response reads. Ensure inference failure never returns fake success or stores fabricated assistant text. Keep PHP >= 8.2.

Deliverable: separate branch, commits, PHPUnit output and known gaps.

## P1 — inference server
**Owner:** inference/runtime agent (unassigned). **Status:** OPEN only if self-hosting is chosen.

Inspect hardware before choosing model size. Implement a small server matching `rebuild/ARCHITECTURE.md`; distinguish process liveness from model readiness; add auth, request limits, timeouts, bounded output, safe logs and graceful shutdown. Document deployment and resource usage.

Deliverable: reproducible deployment, model/license facts and live inference evidence.

## P2 — integration and acceptance
**Owner:** ChatGPT coordinator. **Status:** WAITING for endpoint and CI.

Inspect CI, fix integration defects, configure secrets safely, run `TEST_PLAN.md`, and verify multi-turn context and user isolation.

Deliverable: green CI, redacted live evidence and updated status.

## P3 — deployment and operations
**Owner:** deployment agent (unassigned). **Status:** OPEN.

Document PHP hosting requirements, writable SQLite path, secure inference connection, backups, retention, token rotation, monitoring and recovery. Never expose an unauthenticated model server publicly.

## Definition of done
A task is DONE only when its deliverable exists, commit SHA is recorded, commands are recorded, and test results are reproducible. "I reviewed it" is not completion.
