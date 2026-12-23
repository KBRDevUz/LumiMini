# Next steps for the next agent

Do not mark tasks complete without evidence.

## Gate 1 — integration verification
- [ ] Review PHP 8.2 compatibility and error mapping.
- [ ] Add tests proving history reaches inference and failed inference does not store an exchange.
- [ ] Add local PHP-to-FastAPI integration tests.
- [ ] Confirm no secrets or stack traces reach clients.

## Gate 2 — real model
- [ ] Select a compact instruct GGUF model with a compatible license.
- [ ] Record model card, license, file name, quantization, and SHA-256.
- [ ] Keep weights out of Git.
- [ ] Benchmark RAM and tokens/second on actual hardware.
- [ ] Test Uzbek Latin/Cyrillic, English, Russian, multi-turn context, and long inputs.

## Gate 3 — deploy
- [ ] Provision Linux host/container with adequate RAM.
- [ ] Install python/requirements-inference.txt.
- [ ] Set LUMI_MODEL_PATH, LUMI_INFERENCE_TOKEN, context/token/thread limits.
- [ ] Bind privately and use TLS/reverse proxy for network access.
- [ ] Verify GET /health reports status=ok.
- [ ] Configure PHP LUMI_INFERENCE_URL, LUMI_INFERENCE_TOKEN, LUMI_INFERENCE_TIMEOUT.

## Gate 4 — real answer acceptance
Send through the PHP public API:
1. Salom, sen kimsan?
2. O'zbekiston poytaxti qayer?
3. 2 + 2 nechchi? Tushuntir.
4. Oldingi javobingda qaysi shaharni aytding?

Require relevant non-empty answers, context use, mode=llama_cpp, no canned fallback, and recorded latency/model/checksum/hardware. This gate remains open until a real model answers.

## Gate 5 — hardening
- [ ] Add per-user rate limits and quotas.
- [ ] Add warm-up, graceful shutdown, request IDs, safe metrics.
- [ ] Test concurrent requests and memory pressure.
- [ ] Review prompt injection and output policy.
- [ ] Add model version metadata.
- [ ] Do not assume serverless hosting can run persistent models.

## Rules
Read rebuild/README.md, FACTS.md, NEXT_STEPS.md first. Update TEST_LOG.md after actual tests. Never claim an unchecked test passed.
