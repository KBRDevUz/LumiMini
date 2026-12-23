# Lumi Mini inference infrastructure

This directory documents self-hosted model execution. It is separate from the PHP application and must not be deployed into the shared-hosting document root.

The target architecture is:

```text
Client
  -> Lumi Mini PHP API (shared hosting)
      -> private HTTPS/VPN inference endpoint
          -> llama.cpp server
              -> Lumi-selected GGUF model weights
```

The OpenAI-compatible route is only a wire protocol. It does not require OpenAI or another hosted AI provider. The model server and model weights run under the project's control.

Start with [llama.cpp deployment](llama.cpp/README.md). No model weights are committed to Git. Select a GGUF model only after checking its license, RAM/VRAM requirements, context requirements, and language quality. The model weights' license remains separate from Lumi Mini's repository license.

A future Lumi-trained or fine-tuned model can replace the initial base model without changing the PHP API contract, provided the inference server continues to expose the supported chat-completions interface.
