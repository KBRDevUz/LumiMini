# Rebuild / agent handoff

This folder is the handoff point for AI agents continuing Lumi Mini. Read these files in order:

1. [HANDOFF.md](HANDOFF.md) — current architecture, exact changes, verification facts, and next steps.
2. [AGENT_RULES.md](AGENT_RULES.md) — mandatory constraints for every agent.
3. [STATUS.md](STATUS.md) — current status and open blockers.
4. [PARALLEL-BRANCHES.md](PARALLEL-BRANCHES.md) — overlapping work from other AI agents and the integration decision that must be made before merging.

Do not assume that this folder's existence means a live model has already been deployed. The repository currently contains an inference adapter and mocked unit tests; live inference still requires a model file, inference host, and configuration.
