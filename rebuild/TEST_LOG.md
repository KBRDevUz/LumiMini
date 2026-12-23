# Test log — 2026-12-23

## Previously verified results

| Check | Commit | Result | Evidence |
|---|---|---|---|
| PHP 8.2/8.3/8.4 syntax, Composer and PHPUnit matrix | f10060634b3e7e85d162bf5b974c49a459343719 | PASS | GitHub Actions run 51328704432; all 3 PHP jobs passed |
| FrankenPHP Docker image build | f10060634b3e7e85d162bf5b974c49a459343719 | PASS | Run 51328704432; Buildx image build succeeded, no push |
| PostgreSQL-enabled PHPUnit integration | db16692d8472192099ea0280077a58bf346dccb0 | PASS | Run 51328715697; PostgreSQL service initialized and composer test succeeded |
| Earlier matrix + Docker build | 29b0c957a0024bb9d06b7be2f96a9e8fe2582a1e | PASS | Run 51328619031; PHP 8.2/8.3/8.4 and FrankenPHP build all succeeded |

## Current task — agent/conversation-quality

- Runtime prompt, prompt-contract unit tests, live quality evaluator and workflow changes committed in this branch.
- CI for this branch: PENDING at documentation time; do not infer a pass from earlier commits.
- Live response-quality evaluation: NOT RUN / NOT VERIFIED. It requires LUMI_SMOKE_API_URL and LUMI_SMOKE_API_TOKEN repository secrets and a deployed endpoint configured for mode=model.
- Vercel Preview deployment: NOT RUN.
- No API credentials or full model responses were printed or committed.

## What the new checks prove

- SystemPromptTest verifies required instructions exist in the default prompt.
- The live quality evaluator is designed to verify real model behavior, not mocks. It checks Uzbek Latin answer constraints, arithmetic, clarification behavior and multi-turn recall.
- The evaluator has not yet been run against a real endpoint; its presence is not a quality PASS.
- The new prompt may improve consistency but cannot guarantee that a smaller or differently trained model matches ChatGPT's capabilities.

## Existing blockers

1. Project owner must configure Vercel and PostgreSQL secrets.
2. A real OpenAI-compatible inference endpoint and model ID must be configured in the deployed service.
3. Configure GitHub Actions secrets LUMI_SMOKE_API_URL and LUMI_SMOKE_API_TOKEN before expecting the live workflow to run its HTTP checks.
4. Live inference must return a meaningful novel answer with mode=model and preserve context in follow-up turns.

## CI results for agent/conversation-quality

- GitHub Actions run 51375105313: PHP 8.2, 8.3 and 8.4 PHPUnit jobs PASS; FrankenPHP image build step PASS. Run: https://github.com/KBRDevUz/LumiMini/actions/runs/51375105313
- GitHub Actions run 51375105334: PostgreSQL-enabled PHPUnit workflow PASS. Run: https://github.com/KBRDevUz/LumiMini/actions/runs/51375105334
- GitHub Actions run 51375105184: live-test PHP syntax PASS. The real model HTTP smoke and quality-evaluation steps were SKIPPED because the required repository secrets were not configured. This is not a live inference or quality PASS.
