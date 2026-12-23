# Lumi Mini rebuild handoff

This directory is the engineering handoff for agents continuing the rebuild. Read these files before changing code:

1. [CURRENT-STATE.md](CURRENT-STATE.md) — verified architecture, implementation status and hard constraints.
2. [NEXT-STEPS.md](NEXT-STEPS.md) — ordered implementation and validation plan.
3. [TEST-PLAN.md](TEST-PLAN.md) — required tests and what counts as a real AI response.

Do not claim live inference works until an actual configured model endpoint has answered a real prompt through `POST /v1/chat`. Unit tests with a fake model prove integration behavior only; they do not prove neural inference.
