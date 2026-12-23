# Lumi Mini — rebuild handoff

Read HANDOFF.md, AGENT_RULES.md, STATUS.md, and PARALLEL-BRANCHES.md before changing the inference architecture.

## Architecture
- PHP 8.2 remains the primary application: auth, API, SQLite, context, orchestration.
- Preferred inference route: PHP -> self-hosted llama.cpp server using OpenAI-compatible API and GGUF weights.
- Existing alternative remains supported: PHP -> Python FastAPI -> llama-cpp-python.
- Python is optional; do not migrate the PHP core to Python.
- Model weights are not committed to Git and must live on an inference host.

## Truth and safety
- Never label canned output as model output.
- Configured inference failure returns 503; never silently fall back to fake answers.
- Keep secrets and weights out of Git.
- Test real inference, context, outage behavior, and actual deployment separately.
