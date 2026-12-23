# Project status — 2026-12-23

## Current work
- Integration PR: #8, branch `rebuild/real-inference-handoff`.
- Local inference preparation: branch `agent/local-inference-runtime`, based on PR #8 head `3fef71a0ddaa1eef33f7a0bf306b0dfe0f5c7b11`.
- No PR has been merged by this work.

## Existing PHP application
- PHP API/orchestration, authentication, conversation history and safety policy.
- SQLite and PostgreSQL conversation storage.
- Existing model boundary is currently an OpenAI-compatible HTTP adapter.
- Model runtime and model weights are not present in the PHP container.

## Intended independent inference architecture
- Owner-operated local runtime (initial candidate: llama.cpp).
- Local GGUF weights stored on infrastructure controlled by the project.
- PHP talks to the runtime only over loopback/private transport.
- No OpenAI, Groq, Gemini or other hosted inference provider.
- No silent remote fallback if local inference fails.
- GitHub Actions smoke token authenticates to Lumi Mini API only; it is not an inference provider credential.

## New preparation artifacts
- `scripts/host-capabilities.sh`: read-only host diagnostics; no environment dump or secret output.
- `rebuild/LOCAL_INFERENCE_HOST.md`: local inference architecture and feasibility gates.
- `.github/workflows/local-host-probe.yml`: shell syntax and probe CI.
- User reports SSH access to SurkhandC hosting.

## Not yet verified
- Actual RAM/CPU/disk/process limits of SurkhandC account.
- Whether the hosting provider permits long-running user processes and local loopback sockets.
- Whether llama.cpp can be built/run under the account.
- Suitable GGUF model size/quantization.
- Local runtime deployment, supervision and live model response.

## Next steps
1. Owner runs `sh scripts/host-capabilities.sh` over SSH and provides its non-secret output.
2. Check hosting plan policy for persistent processes and per-process memory/CPU caps.
3. Decide shared-hosting feasibility; if blocked, use a Lumi-controlled VPS/server rather than an external AI inference provider.
4. Implement local-only runtime configuration and test actual inference.
5. Update test evidence only after observing the real CI and live-model results.
