from __future__ import annotations
import os
from pathlib import Path
from threading import Lock
from typing import Any

class ModelNotConfigured(RuntimeError):
    pass

class LlamaCppEngine:
    """Lazy-loaded local GGUF inference engine; no hosted AI provider."""
    def __init__(self) -> None:
        self._model: Any | None = None
        self._lock = Lock()

    def is_configured(self) -> bool:
        path = os.getenv("LUMI_MODEL_PATH", "").strip()
        return bool(path and Path(path).is_file())

    def generate(self, messages: list[dict[str, str]]) -> str:
        path = os.getenv("LUMI_MODEL_PATH", "").strip()
        if not path or not Path(path).is_file():
            raise ModelNotConfigured("Set LUMI_MODEL_PATH to an existing GGUF model file.")
        with self._lock:
            if self._model is None:
                try:
                    from llama_cpp import Llama
                except ImportError as exc:
                    raise RuntimeError("Install python/requirements-inference.txt to enable GGUF inference.") from exc
                self._model = Llama(
                    model_path=path,
                    n_ctx=int(os.getenv("LUMI_CONTEXT_SIZE", "4096")),
                    n_threads=int(os.getenv("LUMI_THREADS", str(max(1, (os.cpu_count() or 2) - 1)))),
                    n_gpu_layers=int(os.getenv("LUMI_GPU_LAYERS", "0")),
                    verbose=False,
                )
            result = self._model.create_chat_completion(
                messages=messages,
                max_tokens=int(os.getenv("LUMI_MAX_TOKENS", "512")),
                temperature=float(os.getenv("LUMI_TEMPERATURE", "0.7")),
            )
        answer = result["choices"][0]["message"].get("content")
        if not isinstance(answer, str) or not answer.strip():
            raise RuntimeError("The model returned an empty completion.")
        return answer.strip()
