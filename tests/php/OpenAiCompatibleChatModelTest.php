<?php

declare(strict_types=1);

namespace LumiMini\Tests;

use LumiMini\Inference\InferenceUnavailableException;
use LumiMini\Cognitive\OpenAiCompatibleChatModel;
use LumiMini\Runtime\HttpTransport;
use PHPUnit\Framework\TestCase;

final class OpenAiCompatibleChatModelTest extends TestCase
{
    public function testSendsConversationAndReturnsModelText(): void
    {
        $transport = new class implements HttpTransport {
            public array $request = [];
            public function post(string $url, array $headers, string $body, int $timeoutSeconds): array {
                $this->request=['url'=>$url,'headers'=>$headers,'payload'=>json_decode($body,true,16,JSON_THROW_ON_ERROR),'timeout'=>$timeoutSeconds];
                return ['status'=>200,'body'=>json_encode(['choices'=>[['message'=>['content'=>'  Generated answer.  ']]]],JSON_THROW_ON_ERROR)];
            }
        };
        $model=new OpenAiCompatibleChatModel('https://inference.example.test/v1/','local-model','test-secret',30,$transport);
        $answer=$model->generate([['role'=>'system','content'=>'Be helpful.'],['role'=>'user','content'=>'Explain gravity.']]);
        self::assertSame('Generated answer.',$answer);
        self::assertSame('https://inference.example.test/v1/chat/completions',$transport->request['url']);
        self::assertSame('Bearer test-secret',$transport->request['headers']['Authorization']);
        self::assertSame('local-model',$transport->request['payload']['model']);
        self::assertFalse($transport->request['payload']['stream']);
        self::assertSame(30,$transport->request['timeout']);
    }
    public function testRejectsFailedResponse(): void {
        $transport=new class implements HttpTransport { public function post(string $url,array $headers,string $body,int $timeoutSeconds): array { return ['status'=>503,'body'=>'{}']; } };
        $this->expectException(InferenceUnavailableException::class);
        (new OpenAiCompatibleChatModel('http://127.0.0.1:8080/v1','local',null,5,$transport))->generate([['role'=>'user','content'=>'Hello']]);
    }
    public function testRejectsEmptyAndMalformedContent(): void {
        foreach (['{"choices":[{"message":{"content":" "}}]}','"not-an-object"'] as $body) {
            $transport=new class($body) implements HttpTransport {
                public function __construct(private string $body) {}
                public function post(string $url,array $headers,string $request,int $timeoutSeconds): array { return ['status'=>200,'body'=>$this->body]; }
            };
            try {
                (new OpenAiCompatibleChatModel('http://localhost:8080/v1','local',null,5,$transport))->generate([['role'=>'user','content'=>'Hello']]);
                self::fail('Invalid model response should throw.');
            } catch (InferenceUnavailableException) {}
        }
    }
    public function testRejectsOversizedResponse(): void {
        $transport=new class implements HttpTransport { public function post(string $url,array $headers,string $body,int $timeoutSeconds): array { return ['status'=>200,'body'=>str_repeat('x',65537)]; } };
        $this->expectException(InferenceUnavailableException::class);
        (new OpenAiCompatibleChatModel('http://localhost:8080/v1','local',null,5,$transport))->generate([['role'=>'user','content'=>'Hello']]);
    }
}
