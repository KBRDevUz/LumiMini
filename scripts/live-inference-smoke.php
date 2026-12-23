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

$headers = ['Authorization' => 'Bearer ' . $token];
$conversationId = 'live-smoke-test';

$first = $kernel->handle(
    'POST',
    '/v1/chat',
    $headers,
    json_encode([
        'conversation_id' => $conversationId,
        'message' => 'What is 19 + 23? Reply with only the number.',
    ], JSON_THROW_ON_ERROR),
);

if ($first['status'] !== 200 || ($first['body']['mode'] ?? null) !== 'model') {
    throw new RuntimeException('First live model request failed: ' . json_encode($first, JSON_UNESCAPED_SLASHES));
}

$firstAnswer = trim((string) ($first['body']['response'] ?? ''));
if ($firstAnswer === '' || !preg_match('/\b42\b/', $firstAnswer)) {
    throw new RuntimeException('The live model returned an unexpected first answer: ' . $firstAnswer);
}

$followup = $kernel->handle(
    'POST',
    '/v1/chat',
    $headers,
    json_encode([
        'conversation_id' => $conversationId,
        'message' => 'What was the answer to my previous calculation? Reply with only the number.',
    ], JSON_THROW_ON_ERROR),
);

if ($followup['status'] !== 200 || ($followup['body']['mode'] ?? null) !== 'model') {
    throw new RuntimeException('Live model follow-up failed: ' . json_encode($followup, JSON_UNESCAPED_SLASHES));
}

$followupAnswer = trim((string) ($followup['body']['response'] ?? ''));
if (($followup['body']['context_messages'] ?? 0) < 2
    || !preg_match('/\b42\b/', $followupAnswer)) {
    throw new RuntimeException('The model did not use the stored conversation context: ' . $followupAnswer);
}

printf(
    "LIVE INFERENCE PASS\nmodel: %s\nmode: %s\nfirst response: %s\nfollow-up response: %s\ncontext messages: %d\n",
    $config->inferenceModel,
    $followup['body']['mode'],
    $firstAnswer,
    $followupAnswer,
    $followup['body']['context_messages'],
);
