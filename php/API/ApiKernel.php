<?php

declare(strict_types=1);

namespace LumiMini\API;

use LumiMini\Cognitive\InferenceException;
use LumiMini\Cognitive\Orchestrator;
use LumiMini\Context\ContextBuilder;
use LumiMini\Memory\ConversationRepository;
use LumiMini\Runtime\Config;
use LumiMini\Safety\SafetyPolicy;
use Throwable;

final class ApiKernel
{
    public function __construct(
        private readonly Config $config,
        private readonly ConversationRepository $conversations,
        private readonly Orchestrator $orchestrator,
        private readonly SafetyPolicy $policy,
        private readonly ContextBuilder $contextBuilder,
    ) {
    }

    /** @return array{status: int, body: array<string, mixed>} */
    public function handle(string $method, string $path, array $headers, string $rawBody): array
    {
        if ($method === 'GET' && $path === '/health') {
            return ['status' => 200, 'body' => ['status' => 'ok', 'engine' => 'lumi-mini-php-core']];
        }
        if ($method !== 'POST' || $path !== '/v1/chat') {
            return ['status' => 404, 'body' => ['error' => 'not_found']];
        }

        $token = $this->bearerToken($headers);
        $userId = $token === null ? null : $this->config->userForBearerToken($token);
        if ($userId === null) {
            return ['status' => 401, 'body' => ['error' => 'unauthorized']];
        }
        if (strlen($rawBody) > 65536) {
            return ['status' => 413, 'body' => ['error' => 'payload_too_large']];
        }

        try {
            $payload = json_decode($rawBody, true, 32, JSON_THROW_ON_ERROR);
            if (!is_array($payload)) {
                return ['status' => 400, 'body' => ['error' => 'invalid_json']];
            }
            $message = $this->policy->validateInput($payload['message'] ?? null, $this->config->maxMessageLength);
            $conversationId = $payload['conversation_id'] ?? null;
            if ($conversationId !== null && (!is_string($conversationId)
                || !preg_match('/^[A-Za-z0-9_-]{1,64}$/D', $conversationId))) {
                return ['status' => 400, 'body' => ['error' => 'invalid_conversation_id']];
            }
            $conversationId ??= bin2hex(random_bytes(16));

            $history = $this->contextBuilder->build(
                $this->conversations->recent($userId, $conversationId, $this->config->contextMessageLimit)
            );
            $result = $this->orchestrator->respond($message, $history);
            $response = $this->policy->validateOutput($result['response']);
            $this->conversations->appendExchange($userId, $conversationId, $message, $response);

            return [
                'status' => 200,
                'body' => [
                    'conversation_id' => $conversationId,
                    'intent' => $result['intent'],
                    'mode' => $result['mode'],
                    'response' => $response,
                    'context_messages' => count($history),
                ],
            ];
        } catch (\JsonException) {
            return ['status' => 400, 'body' => ['error' => 'invalid_json']];
        } catch (\InvalidArgumentException $error) {
            return ['status' => 422, 'body' => ['error' => 'invalid_request', 'message' => $error->getMessage()]];
        } catch (InferenceException $error) {
            error_log('Lumi Mini inference unavailable: ' . $error->getMessage());
            return ['status' => 503, 'body' => ['error' => 'inference_unavailable']];
        } catch (Throwable $error) {
            error_log('Lumi Mini request failed: ' . $error::class);
            return ['status' => 500, 'body' => ['error' => 'internal_error']];
        }
    }

    private function bearerToken(array $headers): ?string
    {
        $authorization = null;
        foreach ($headers as $name => $value) {
            if (is_string($name) && strtolower($name) === 'authorization' && is_string($value)) {
                $authorization = $value;
                break;
            }
        }
        if ($authorization === null || !preg_match('/^Bearer ([A-Za-z0-9._~+\/-]{32,512}={0,2})$/D', $authorization, $matches)) {
            return null;
        }
        return $matches[1];
    }
}
