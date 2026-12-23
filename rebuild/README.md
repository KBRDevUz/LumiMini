# Lumi Mini rebuild handoff

This directory is the engineering handoff for agents continuing the rebuild. Read these files before changing code:

1. [AGENT-HANDOFF.md](AGENT-HANDOFF.md) — where each agent works, who needs to do what, access limits and coordination rules.
2. [WORKLOG.md](WORKLOG.md) — exact files changed, work completed, test evidence and remaining blockers.
3. [CURRENT-STATE.md](CURRENT-STATE.md) — verified architecture, implementation status and hard constraints.
4. [NEXT-STEPS.md](NEXT-STEPS.md) — ordered implementation and validation plan.
5. [TEST-PLAN.md](TEST-PLAN.md) — required tests and what counts as a real AI response.

Do not claim live inference works until an actual configured model endpoint has answered a real prompt through `POST /v1/chat`. Unit tests with a fake model prove integration behavior only; they do not prove neural inference.
