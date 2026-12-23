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

The unit test and PHP syntax checks are intended to run in the repository's PHP CI workflow on pushes to `feature/**` and `rebuild/**`. Record the resulting workflow run and exact status here after it completes.

The live HTTP test requires private `LUMI_SMOKE_API_URL` and `LUMI_SMOKE_API_TOKEN` secrets for a deployed API configured with a real inference endpoint. If those secrets are absent, live inference is **NOT RUN**, not PASS. No real endpoint credentials or model host were available to this session, so no genuine model response is claimed.

## Remaining quality work

The three-turn smoke test is a narrow regression gate, not a complete conversational benchmark. Before claiming production quality, evaluate a representative prompt set in Uzbek and English for instruction following, factuality, context retention, ambiguity handling, refusal behavior, latency and cost. Prefer a separate judge model or human review for open-ended semantic quality; do not grade free-form answers using brittle exact-string checks alone.

## Execution note

The implementation is proposed in PR #17. CI and live inference must be checked on the PR head before merge; do not treat the feature-branch run or the presence of this document as proof of a successful live model response.
