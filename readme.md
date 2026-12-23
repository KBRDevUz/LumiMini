# LUMI MINI — MASTER ENGINEERING SPECIFICATION

## Project Identity

Name: Lumi Mini  
Type: Independent Lightweight AI Engine  
Primary Language: PHP  
Secondary Language: Python  
Primary Infrastructure: Shared Hosting  
Remote Infrastructure: Vercel / Remote Linux Services  
Repository: Private GitHub Repository

## 1. Fundamental Architecture

Lumi Mini MUST be a PHP-first independent AI engine.

PHP is the primary implementation language and must own the main application lifecycle, request processing, internal orchestration, memory management, context management, API management and system configuration.

Python is a secondary language used exclusively for computational tasks that are impractical or inefficient to implement in PHP.

Do not migrate the entire project to Python.

Do not require Python on the primary shared hosting environment.

The primary PHP application must remain functional even when all remote Python services are unavailable, except for capabilities that explicitly require remote inference.

## 2. PHP Core Engine

Implement the following modules in PHP:

- Core Engine
- Request Manager
- Cognitive Orchestrator
- Context Engine
- Memory Engine
- Conversation Manager
- Task Router
- Decision Controller
- Response Processor
- Rules Engine
- API Gateway
- Authentication
- Configuration Manager
- Logging
- Resource Manager
- Safety and Policy Engine

Use clean PHP architecture, strict typing, interfaces, dependency injection where justified and modular components.

Avoid unnecessary frameworks and dependencies.

## 3. Remote Python Services

Python services must operate independently from the primary shared hosting.

Use FastAPI for remote services.

Python responsibilities may include:

- Neural network inference
- Advanced NLP processing
- Model execution
- Model quantization
- Tokenizer implementations
- Embedding generation
- Computationally expensive text processing
- Offline training and evaluation

Every Python service must expose a documented HTTP interface.

PHP must communicate with Python through authenticated HTTP requests.

Implement:
- Request timeouts
- Retry policies
- Error handling
- Service health checks
- Response validation
- Fallback behavior

Python services must be optional wherever technically possible.

## 4. Independent Intelligence

Lumi Mini must have its own internal engine.

Do not build a wrapper around external AI providers.

Implement the internal architecture independently.

Support model adapters for:
- GGUF
- ONNX
- PyTorch
- Future custom models

External AI providers must be optional integrations.

The system must support future development of Lumi's own language model.

Distinguish rule-based processing from actual neural language generation.

## 5. Cognitive Architecture

Implement:

- Intent Recognition
- Task Classification
- Contextual Interpretation
- Reasoning Orchestration
- Decision Making
- Task Decomposition
- Response Planning
- Output Validation

The Cognitive Engine must coordinate the available capabilities rather than pretending that every operation is advanced reasoning.

## 6. Memory and Context

Implement:

- Working Memory
- Short-Term Memory
- Long-Term Memory
- Conversation History
- Context Retrieval
- Context Compression
- Memory Indexing
- Persistent Storage

Primary storage must work with SQLite or another compatible database available on shared hosting.

Implement user-level data isolation.

## 7. Safety and Content Policy

Implement an independent, configurable Safety and Policy Engine.

Requirements:
- Explicit content policy configuration.
- Input and output validation.
- Configurable moderation levels.
- Protection against prompt injection.
- Protection against unsafe tool execution.
- Clear separation between policy decisions and model inference.

Do not rely entirely on external providers to determine content policy.

Do not implement arbitrary censorship that silently destroys ordinary conversation or legitimate technical discussion.

## 8. Resource Constraints

Primary shared hosting:
- Approximately 2.5 GB RAM.
- Approximately 5 GB disk.
- PHP available.
- Python unavailable.
- No guaranteed GPU.

Optimize PHP Core for this environment.

Do not attempt to load large neural models directly into PHP shared hosting.

Remote Python inference must have independent resource limits.

Use lazy loading, caching, configurable context limits and controlled concurrency.

## 9. Deployment Architecture

Primary:
PHP shared hosting.

Secondary:
Vercel serverless Python API.

Optional:
Independent Linux inference server.

Important:
Vercel must not be assumed to support permanent model processes or unrestricted background execution.

Keep model inference deployable independently from Vercel.

## 10. Development Standards

- PHP 8.2+
- Python 3.12+
- FastAPI
- SQLite
- PHPUnit
- Pytest
- GitHub Actions

Use separate dependency management for PHP and Python.

Do not commit model weights, credentials or secrets.

Document every public API and internal module.

## 11. Project Structure

lumi-mini/
  php/
    Core/
    Cognitive/
    Context/
    Memory/
    Router/
    Safety/
    API/
    Runtime/

  python/
    services/
    inference/
    tokenizer/
    nlp/
    embeddings/
    training/

  models/
    README.md

  tests/
    php/
    python/
    integration/

  docs/
    architecture/
    api/
    deployment/
    research/

  config/
  scripts/
  composer.json
  requirements.txt
  README.md
  .gitignore

The structure may be refined based on actual implementation requirements.

## 12. Development Roadmap

PHASE 1:
Build PHP Core Engine and basic API.

PHASE 2:
Implement Memory, Context and Cognitive Orchestration in PHP.

PHASE 3:
Develop remote Python microservices.

PHASE 4:
Integrate a real compact language model.

PHASE 5:
Implement inference adapters and quantization.

PHASE 6:
Optimize resource consumption.

PHASE 7:
Develop custom model research and training infrastructure.

PHASE 8:
Deploy and test the complete system.

## 13. Agent Instructions

Before implementing anything:

1. Inspect the repository.
2. Verify hosting compatibility.
3. Review the existing project structure.
4. Identify architectural risks.
5. Propose an implementation plan.

Work incrementally.

Never replace PHP Core with Python.

Never make external AI APIs mandatory.

Never claim an unimplemented capability exists.

Run tests after each significant implementation.

Keep PHP and Python services independently deployable.

## FIRST OBJECTIVE

Build a functional PHP-based Lumi Mini Core that can run on ordinary shared hosting without Python.

Then develop the remote Python services as independent extensions.

The final architecture must remain modular, portable and independent of any single AI provider.

**LUMI MINI — Independent Intelligence. Minimal Resources.**

## Phase 1 implementation

Two self-hosted inference transports are supported: preferred direct PHP -> llama.cpp OpenAI-compatible server -> GGUF, and optional PHP -> Python FastAPI -> llama-cpp-python -> GGUF. Both implement the same InferenceProvider interface. Configure LUMI_INFERENCE_BASE_URL and LUMI_INFERENCE_MODEL together to select direct inference; otherwise the existing Python provider is used. A real GGUF model returned 42 through the PHP API in GitHub Actions run https://github.com/KBRDevUz/LumiMini/actions/runs/51328189282. This proves CI inference only; production inference is not deployed. Third-party base weights are not Lumi-trained or owned weights. See docs/development/REAL-INFERENCE.md, inference/llama.cpp/README.md, and rebuild/HANDOFF.md.

## License

This source is provided under the proprietary, view-only terms in [`LICENSE`](LICENSE). It is not open source: viewing is permitted, but operational use, execution, modification, redistribution, and other use require prior written permission. A license restricts legal permissions; it cannot technically prevent people from accessing or copying source made publicly available.
