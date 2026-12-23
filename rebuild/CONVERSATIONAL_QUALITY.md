# Conversational quality and real-model acceptance

Date: 2026-12-23  
Branch: `feature/conversational-quality-gpt6`  
Base: `rebuild/real-inference-handoff`

## Goal

Improve Lumi Mini's default instruction so a configured model behaves like a useful general-purpose conversational assistant: understand intent, answer in the user's language, use the supplied history, be accurate, and avoid canned filler or fabricated capabilities.

This is a behavior target, not a claim that Lumi Mini is the same model as ChatGPT or GPT-6. Different inference models have different capabilities, and a prompt cannot make a smaller model equal a larger one.

## Changes

- Replaced the minimal default system prompt in `php/Runtime/Config.php` with explicit conversational-quality guidance.
- Aligned the standalone `Orchestrator` default prompt with the same behavior expectations.
- Added a unit test that verifies the default prompt includes language matching, conversation history, direct answers and honesty constraints.
- Expanded `scripts/live-inference-smoke.php` from two to three real HTTP turns:
  1. Novel science question with a requested exact phrase.
  2. Follow-up that must recall the phrase from prior context.
  3. Uzbek Latin question that must identify Toshkent/Tashkent.
- The smoke test rejects `mode=rule_based`, empty output, missing history, wrong factual response and non-200 responses. It contains no mock transport or canned-answer fallback.

## Test evidence

The unit test and PHP syntax checks completed successfully on commit `f4384dd4d5c0619d946650a7ff4445af31029f53`:

- PHP CI run [51374676235](https://github.com/KBRDevUz/LumiMini/actions/runs/51374676235): PHP 8.2, 8.3 and 8.4 PHPUnit jobs PASS; FrankenPHP container build PASS.
- PHP tests run [51374676216](https://github.com/KBRDevUz/LumiMini/actions/runs/51374676216): PASS, including the PostgreSQL service workflow.
- PR validation run [51374685926](https://github.com/KBRDevUz/LumiMini/actions/runs/51374685926): PASS.
- PHP 8.2 PHPUnit output: 19 tests, 43 assertions, 2 skipped. The optional PostgreSQL tests are covered by the separate PostgreSQL-enabled workflow.

The live HTTP test requires private `LUMI_SMOKE_API_URL` and `LUMI_SMOKE_API_TOKEN` secrets for a deployed API configured with a real inference endpoint. Live workflow run [51374676202](https://github.com/KBRDevUz/LumiMini/actions/runs/51374676202) completed its syntax and secret-preflight checks, but the actual API request was **SKIPPED** because the secrets are absent. Live inference is therefore **NOT RUN**, not PASS. No real endpoint credentials or model host were available to this session, so no genuine model response is claimed.

## Remaining quality work

The three-turn smoke test is a narrow regression gate, not a complete conversational benchmark. Before claiming production quality, evaluate a representative prompt set in Uzbek and English for instruction following, factuality, context retention, ambiguity handling, refusal behavior, latency and cost. Prefer a separate judge model or human review for open-ended semantic quality; do not grade free-form answers using brittle exact-string checks alone.

## Execution note

The implementation is proposed in PR #17. CI and live inference must be checked on the PR head before merge; do not treat the feature-branch run or the presence of this document as proof of a successful live model response.
