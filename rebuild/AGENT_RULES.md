# Mandatory rules for AI agents working on Lumi Mini

1. Read `readme.md`, `docs/phase-1-status.md`, `docs/development/REAL-INFERENCE.md`, and this folder before changing code.
2. Inspect the current branch, working tree, recent commits, and CI status before edits.
3. PHP 8.2+ is the primary application runtime. Never rewrite the core in Python, Node.js, or another language.
4. Python is optional and secondary. Use it only for separately deployed computational services such as inference, embeddings, or offline evaluation.
5. Do not load model weights on shared hosting. The PHP app calls a separate inference server over HTTP.
6. Never call a canned response, regex, keyword lookup, or hard-coded template “AI generation”.
7. Only report `mode: "model"` after non-empty text is received from the configured model endpoint.
8. If configured inference fails, return an explicit error. Never silently fall back to a fixed answer.
9. Preserve user isolation: every conversation query must be scoped by authenticated user ID and conversation ID.
10. Never accept user identity from an untrusted request field.
11. Never commit API keys, bearer tokens, private endpoints, model weights, database files, or user conversation data.
12. Do not log request text, authorization headers, or secrets.
13. Keep request timeouts and response-size limits. Do not follow redirects with authorization headers.
14. Add deterministic PHPUnit tests for every behavior. Mock external HTTP calls; do not depend on live network access in ordinary unit tests.
15. Distinguish unit tests, integration tests, and live model smoke tests in reports. Never present mocked tests as live AI verification.
16. Run the full test suite and inspect GitHub Actions logs after each meaningful change.
17. Do not delete existing tests to make CI green. Fix implementation defects or correct only genuinely stale assertions.
18. Update API/deployment documentation and this handoff folder after changing configuration, architecture, or behavior.
19. Keep changes incremental, reviewable, and on a feature branch. Do not force-push `main`.
20. Do not invent facts about model availability, hosting limits, licenses, benchmark scores, or completed tests.
21. Respect the repository's proprietary license. Do not change the license or claim this is open source without explicit owner authorization.
22. Before merging, report exact changed files, commit SHA, CI run URL/status, tests executed, live tests not executed, and unresolved blockers.
