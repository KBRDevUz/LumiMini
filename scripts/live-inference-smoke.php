<?php

declare(strict_types=1);

use LumiMini\API\ApiKernel;
use LumiMini\Cognitive\OpenAiCompatibleChatModel;
use LumiMini\Cognitive\Orchestrator;
use LumiMini\Context\ContextBuilder;
use LumiMini\Memory\ConversationStore;
use LumiMini\Router\IntentRouter;
use LumiMini\Runtime\Config;
use LumiMini\Runtime\StreamHttpTransport;
use LumiMini\Safety\SafetyPolicy;

require dirname(__DIR__) . '/vendor/autoload.php';

$config = Config::fromEnvironment();
$token = getenv('LUMI_SMOKE_API_TOKEN');
if (!is_string($token) || strlen($token) < 32) {
    throw new RuntimeException('LUMI_SMOKE_API_TOKEN must contain at least 32 characters.');
}
if (!$config->inferenceEnabled()) {
    throw new RuntimeException('A live inference URL and model ID are required for this smoke test.');
}

$model = new OpenAiCompatibleChatModel(
    $config->inferenceBaseUrl,
    $config->inferenceModel,
    $config->inferenceApiKey,
    $config->inferenceTimeoutSeconds,
    new StreamHttpTransport(),
);

$kernel = new ApiKernel(
    $config,
    new ConversationStore(new PDO('sqlite::memory:')),
    new Orchestrator(new IntentRouter(), $model, $config->systemPrompt),
    new SafetyPolicy(),
    new ContextBuilder(),
);

$result = $kernel->handle(
    'POST',
    '/v1/chat',
    ['Authorization' => 'Bearer ' . $token],
    json_encode([
        'conversation_id' => 'live-smoke-test',
        'message' => 'What is 19 + 23? Reply with only the number.',
    ], JSON_THROW_ON_ERROR),
);

if ($result['status'] !== 200 || ($result['body']['mode'] ?? null) !== 'model') {
    throw new RuntimeException('Live model request failed: ' . json_encode($result, JSON_UNESCAPED_SLASHES));
}

$answer = trim((string) ($result['body']['response'] ?? ''));
if ($answer === '' || !preg_match('/\b42\b/', $answer)) {
    throw new RuntimeException('The live model returned a non-empty but unexpected answer: ' . $answer);
}

printf(
    "LIVE INFERENCE PASS\nmodel: %s\nmode: %s\nresponse: %s\n",
    $config->inferenceModel,
    $result['body']['mode'],
    $answer,
);
