## 10. Parallel AI-agent branches

At the time of this handoff, several other branches contain overlapping inference work:

- [PR #2](https://github.com/KBRDevUz/LumiMini/pull/2) — FastAPI + llama-cpp-python local GGUF service.
- [PR #3](https://github.com/KBRDevUz/LumiMini/pull/3) — this branch, direct PHP → llama.cpp OpenAI-compatible endpoint.
- [PR #4](https://github.com/KBRDevUz/LumiMini/pull/4) — alternate PHP OpenAI-compatible adapter.
- [PR #5](https://github.com/KBRDevUz/LumiMini/pull/5) — documentation-only handoff.

Read `rebuild/PARALLEL-BRANCHES.md` before merging. The master specification explicitly describes FastAPI for remote Python services, so PR #2 is the closest match if that design requirement is retained. PR #3 is a simpler alternative because it removes Python from the inference path. Do not merge duplicate PHP adapters blindly; choose one service contract and reconcile environment-variable names first.

## 11. Repository visibility

GitHub repository metadata reported `KBRDevUz/LumiMini` as **public** during this review. Some older branch docs say private; that is not currently accurate. Do not store secrets in the repository. No visibility setting was changed by this work.
