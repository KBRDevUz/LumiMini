# Lumi Mini — rebuild handoff

This directory is the handoff area for the real-inference rebuild. Read the status, workspace map, task board, owner guide, architecture, test plan/log, live smoke guide, deployment guide, changes and AI handoff before editing.

## Critical architecture decision

The project owner requires Lumi Mini to generate responses without external AI/model providers. The intended direction is a self-hosted local inference runtime (initial candidate: llama.cpp) with model weights operated by the project. PHP remains the API/orchestration layer and communicates with the runtime over loopback/private transport. No remote-provider fallback is allowed.

## Current preparation

- `LOCAL_INFERENCE_HOST.md` explains hosting feasibility checks and the intended architecture.
- `../scripts/host-capabilities.sh` collects non-secret host diagnostics.
- User reports SSH access to SurkhandC. SSH access alone does not establish sufficient RAM, CPU, disk, binary execution or persistent-process permissions.
- Run the probe on the actual hosting account before selecting or downloading model weights.

## Evidence discipline

A green PHP CI or a successful shell probe on GitHub-hosted Ubuntu does not prove that the SurkhandC host can run an LLM. Do not call local inference complete until the runtime starts on the actual host and returns a real novel answer plus multi-turn recall.

No merge to main or PR #8 has been performed by this contribution.
