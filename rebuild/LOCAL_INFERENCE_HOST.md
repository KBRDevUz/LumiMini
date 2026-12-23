# Self-hosted local inference on SurkhandC

## Goal

Run Lumi Mini's language model on infrastructure controlled by the project owner. No OpenAI, Groq, Gemini, hosted model API, or third-party inference account is required. The GitHub Actions smoke-test bearer token remains an authentication credential for Lumi Mini's own API; it is not a model-provider key.

## Important architecture boundary

The PHP application handles HTTP, authentication, conversation history, context construction and safety policy. A local inference runtime (initial candidate: llama.cpp) loads model weights from disk and performs token generation on the same host. PHP talks only to that local process over loopback. The runtime must not be exposed publicly.

A local HTTP socket between PHP and llama.cpp is an internal process boundary, not an external AI provider. The model weights and runtime are operated by Lumi.

## Hosting compatibility must be measured first

Shared hosting commonly restricts long-running processes, memory, CPU time, executable binaries and outbound/inbound sockets. SSH access alone does not prove that a model server can remain alive. Do not install a model or download multi-gigabyte weights until the limits are known.

Run the read-only capability probe from the Lumi project directory:

```sh
sh scripts/host-capabilities.sh
```

The script reports OS/architecture, CPU count, memory, free disk, process limits, background-process behavior, PHP/compiler tools and visible GPU support. It does not print environment variables or secrets, install software, or persist a process.

Also check the SurkhandC control panel/plan details for:
- RAM limit per account/process and total account RAM.
- CPU quota and process execution time limit.
- Whether custom Linux binaries may execute from the account home directory.
- Whether background processes are terminated, and whether SSH sessions may use `nohup`, `screen`, `tmux`, or user-level systemd.
- Disk quota and inode quota.
- Whether loopback TCP ports are permitted.
- Whether the provider supports a persistent service/daemon or requires a VPS.

## Decision gates

1. **Host capability:** inspect the probe output and hosting policy.
2. **Runtime feasibility:** build or obtain a llama.cpp binary matching the host architecture and libc; verify it runs without root privileges.
3. **Model fit:** choose a GGUF model only after RAM/CPU/disk are known. Leave memory headroom for PHP, database, OS and KV cache. Quantization reduces weight size but does not remove runtime/KV-cache requirements.
4. **Process supervision:** use the host's supported persistent-process mechanism. A shell background job is not a production supervisor.
5. **Private transport:** bind the inference server to `127.0.0.1` only. Never expose an unauthenticated model endpoint to the internet.
6. **PHP integration:** replace vendor-oriented configuration with explicit local runtime configuration, health/readiness checks, bounded requests and clear 503 errors. No remote fallback.
7. **Acceptance:** test novel prompts, multi-turn history, server restart, unavailable-runtime failure and resource behavior. Only a real response from the local model can pass live inference.

## If shared hosting cannot meet the requirements

Do not try to bypass provider limits. Keep `lumi.kirame.uz` on the current hosting for the PHP/API layer if appropriate, and move the local model runtime to a Lumi-controlled VPS/server with sufficient RAM/CPU/GPU. The PHP app can reach that machine over a private network or authenticated TLS tunnel. This remains self-hosted and provider-independent at the AI inference layer.

## Current status

- SSH access: owner reports it is available.
- Actual resource limits and daemon policy: not yet measured.
- llama.cpp binary: not installed/verified.
- GGUF weights: not selected or downloaded.
- Local inference from Lumi Mini: not yet implemented or verified.
- No provider credentials are needed for the intended final architecture.
