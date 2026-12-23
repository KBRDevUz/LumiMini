# Project owner guide — what you can do yourself

You do not need to code every part personally. The owner-side work is mostly account setup and secret configuration; the coordinator can keep writing and testing source code.

## 1. Vercel — you can do this yourself

1. Open Vercel and import KBRDevUz/LumiMini from GitHub.
2. Select the branch rebuild/real-inference-handoff for a Preview deployment.
3. If Vercel asks for a framework, select Container.
4. Add the database and API environment variables listed in VERCEL_DEPLOYMENT.md.
5. Deploy a Preview and open /health.
6. Do not deploy Production or merge to main until CI and Preview checks pass.

You need access to your Vercel account. If a build fails, send the error log with all tokens, passwords and connection strings removed.

## 2. PostgreSQL — you can do this yourself

1. Create a managed PostgreSQL database with a provider you trust.
2. Copy the connection details into Vercel Project Settings as secrets.
3. Build the PDO DSN in this form: pgsql:host=DB_HOST;port=5432;dbname=DB_NAME;sslmode=require
4. Set LUMI_DATABASE_DSN, LUMI_DATABASE_USER and LUMI_DATABASE_PASSWORD.
5. Set LUMI_API_TOKENS to a JSON array with a fresh random token (32+ characters) mapped to an internal user ID.
6. Redeploy Preview and test an authenticated POST /v1/chat request.

Never paste database credentials or API tokens into this chat, GitHub issues, source files or screenshots.

## 3. Inference — choose one route

### A. Existing compatible provider
Find an endpoint that supports OpenAI-compatible chat completions. Note the base URL and exact model ID. Add those values privately in Vercel as LUMI_INFERENCE_BASE_URL, LUMI_INFERENCE_MODEL and (if required) LUMI_INFERENCE_API_KEY.

### B. Your own machine or VPS
The machine must stay online and reachable from Vercel over HTTPS. Report CPU, RAM, GPU/VRAM, disk and OS before choosing GGUF weights. Do not expose an unauthenticated llama.cpp server publicly.

The actual model host is separate from the Vercel PHP application.

## 4. What ChatGPT can handle without you

- PHP architecture and implementation.
- SQLite/PostgreSQL storage adapters.
- Unit/integration tests and GitHub Actions.
- Dockerfile, Caddyfile and Vercel configuration.
- Documentation, error handling, security review and inference integration once an endpoint exists.

## 5. What needs your access or decision

- Creating/linking the Vercel project.
- Creating a managed PostgreSQL database and adding its secrets.
- Choosing an inference provider or supplying a machine for self-hosting.
- Authorizing any deployment into your account.

If you want another AI to help, assign it one item from AGENT_TASKS.md and require it to report its workspace and commit. Do not have two AIs edit the same files concurrently.

## Handoff report template

    Agent/model:
    Where I am running:
    Repository + branch:
    Starting commit:
    Task accepted:
    Files changed:
    Commands run:
    Test results (include exit codes):
    Live inference performed? (yes/no; evidence):
    Blockers:
    Help needed from:
    Next action:
