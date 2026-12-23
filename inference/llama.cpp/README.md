# Self-hosted inference with llama.cpp

This is the first intended inference runtime for Lumi Mini's own model deployment. llama.cpp runs the GGUF model on a separate Linux machine; the PHP shared-hosting application only sends authenticated HTTP requests to it.

The llama.cpp server supports CPU/GPU inference for quantized models and an OpenAI-compatible chat-completions API. The official project publishes a server Docker image. See the [official server documentation](https://github.com/ggml-org/llama.cpp/tree/master/tools/server) and [Docker instructions](https://github.com/ggml-org/llama.cpp/blob/master/docs/docker.md).

## 1. Requirements

- A separate Linux host or machine capable of running the selected GGUF model.
- Docker Engine.
- A GGUF instruction-tuned chat model.
- Enough RAM/VRAM for the model weights, KV cache, context length, and runtime overhead.
- Private network access or an HTTPS reverse proxy between PHP hosting and the inference host.

The PHP shared-hosting plan's 2.5 GB RAM and 5 GB disk are not the model server's resources. Do not try to load model weights on the shared-hosting PHP account.

## 2. Place the model

Create a private model directory on the inference host and place the selected GGUF file there:

```sh
sudo mkdir -p /opt/lumi/models
sudo chown "$USER":"$USER" /opt/lumi/models
# Copy your licensed model file to:
# /opt/lumi/models/<model-file>.gguf
```

Do not upload model weights to this Git repository. Record the exact model repository, file name, quantization, checksum, and license in the deployment inventory.

## 3. Start llama.cpp

Replace the GGUF filename with the exact file you selected:

```sh
docker run -d \
  --name lumi-inference \
  --restart unless-stopped \
  -p 127.0.0.1:8080:8080 \
  -v /opt/lumi/models:/models:ro \
  ghcr.io/ggml-org/llama.cpp:server \
  -m /models/<model-file>.gguf \
  --host 0.0.0.0 \
  --port 8080 \
  -c 2048 \
  -n 512
```

This binds the host port to loopback, not to every public network interface. Put an authenticated HTTPS reverse proxy or private VPN in front of it if the PHP host is on another machine. Do not expose an unauthenticated inference port to the public internet.

For a GPU host, use the matching official GPU image and runtime configuration from the upstream documentation. Do not add GPU flags to a host that has no compatible GPU runtime.

## 4. Check model readiness and chat completion

On the inference host:

```sh
curl --fail http://127.0.0.1:8080/health
curl --fail http://127.0.0.1:8080/v1/models
```

Then test the chat-completions route. If your reverse proxy requires authentication, add its authorization header:

```sh
curl --fail http://127.0.0.1:8080/v1/chat/completions \
  -H "Content-Type: application/json" \
  -d '{
    "model": "lumi-local",
    "messages": [
      {"role": "system", "content": "You are Lumi Mini."},
      {"role": "user", "content": "Explain what a neural network is in two sentences."}
    ],
    "stream": false
  }'
```

Confirm the response contains non-empty `choices[0].message.content`. The exact model identifier accepted by llama.cpp should be read from `/v1/models` and used as `LUMI_INFERENCE_MODEL`. Do not assume the placeholder `lumi-local` is accepted by every server configuration.

## 5. Connect PHP to the private endpoint

Set these server-side environment values in the PHP hosting panel:

```dotenv
LUMI_INFERENCE_BASE_URL=https://inference.your-domain.example/v1
LUMI_INFERENCE_MODEL=<exact-model-id-from-v1-models>
LUMI_INFERENCE_API_KEY=<reverse-proxy-secret-if-required>
LUMI_INFERENCE_TIMEOUT_SECONDS=45
```

The URL is the HTTPS reverse-proxy address reachable from the PHP host, not the inference machine's loopback address. The API key is optional only when the private network/reverse proxy provides equivalent access control.

## 6. End-to-end acceptance test

1. Verify the inference host's health endpoint.
2. Verify `/v1/models` lists the loaded model.
3. Call Lumi Mini's authenticated `POST /v1/chat` with a question that is not a greeting or keyword lookup.
4. Confirm HTTP 200 and `mode: "model"`.
5. Confirm the response contains generated content that addresses the question.
6. Send a follow-up that refers to the prior answer; confirm the model uses the prior turn.
7. Stop the model server and confirm Lumi Mini returns HTTP 503 `inference_unavailable`.
8. Restart the model server and confirm inference recovers.

## 7. Model ownership and licensing

Running a downloaded GGUF model on your own server gives control over inference and data flow; it does not automatically make the underlying model weights Lumi's intellectual property. Check the upstream model license and attribution obligations. A genuinely Lumi-owned model requires a separate training/fine-tuning, dataset provenance, evaluation, and release plan. Keep that work separate from the PHP core and do not claim a base model is Lumi-trained.

## References

- [llama.cpp server README](https://github.com/ggml-org/llama.cpp/tree/master/tools/server)
- [llama.cpp Docker documentation](https://github.com/ggml-org/llama.cpp/blob/master/docs/docker.md)
