<?php
declare(strict_types=1);
namespace LumiMini\Runtime;
use RuntimeException;
final class Config
{
    public function __construct(
        public readonly string $databasePath,
        private readonly array $apiTokens,
        public readonly int $maxMessageLength,
        public readonly int $contextMessageLimit,
        public readonly ?string $inferenceBaseUrl,
        public readonly ?string $inferenceModel,
        public readonly ?string $inferenceApiKey,
        public readonly int $inferenceTimeoutSeconds,
        public readonly string $systemPrompt,
        public readonly ?string $databaseDsn,
        public readonly ?string $databaseUser,
        public readonly ?string $databasePassword,
    ) {}
    public static function fromEnvironment(): self
    {
        $raw=getenv('LUMI_API_TOKENS');
        $decoded=is_string($raw)&&$raw!==''?json_decode($raw,true,16,JSON_THROW_ON_ERROR):[];
        if (!is_array($decoded)||!array_is_list($decoded)) throw new RuntimeException('LUMI_API_TOKENS must be a JSON array.');
        $tokens=[];
        foreach ($decoded as $entry) {
            if (!is_array($entry)||!isset($entry['token'],$entry['user_id'])||!is_string($entry['token'])||strlen($entry['token'])<32||!is_string($entry['user_id'])||!preg_match('/^[A-Za-z0-9_-]{1,64}$/D',$entry['user_id'])) throw new RuntimeException('Each API token entry must contain a 32+ character token and a valid user_id.');
            $tokens[hash('sha256',$entry['token'])]=$entry['user_id'];
        }
        $baseUrl=self::optionalString('LUMI_INFERENCE_BASE_URL');
        $model=self::optionalString('LUMI_INFERENCE_MODEL');
        if (($baseUrl===null)!==($model===null)) throw new RuntimeException('LUMI_INFERENCE_BASE_URL and LUMI_INFERENCE_MODEL must be configured together.');
        if ($baseUrl!==null) {
            $parts=parse_url($baseUrl);
            if (!filter_var($baseUrl,FILTER_VALIDATE_URL)||!is_array($parts)||!in_array($parts['scheme']??null,['http','https'],true)||!isset($parts['host'])||isset($parts['user'])||isset($parts['pass'])||isset($parts['query'])||isset($parts['fragment'])) throw new RuntimeException('LUMI_INFERENCE_BASE_URL must be an HTTP(S) URL without credentials, query, or fragment.');
        }
        $dsn=self::optionalString('LUMI_DATABASE_DSN');
        if ($dsn!==null && !str_starts_with($dsn,'pgsql:')) throw new RuntimeException('LUMI_DATABASE_DSN must use the PostgreSQL PDO driver.');
        if ($dsn===null && getenv('VERCEL')==='1') throw new RuntimeException('LUMI_DATABASE_DSN is required on Vercel; ephemeral SQLite storage is disabled.');
        $db=getenv('LUMI_DATABASE_PATH');
        return new self(
            is_string($db)&&$db!==''?$db:dirname(__DIR__,2).'/var/lumi.sqlite',
            $tokens,
            min(self::positiveInt('LUMI_MAX_MESSAGE_LENGTH',4000),20000),
            min(self::positiveInt('LUMI_CONTEXT_MESSAGE_LIMIT',8),50),
            $baseUrl,$model,self::optionalString('LUMI_INFERENCE_API_KEY'),
            min(self::positiveInt('LUMI_INFERENCE_TIMEOUT_SECONDS',45),120),
            self::optionalString('LUMI_SYSTEM_PROMPT')??'You are Lumi Mini, a helpful assistant. Answer accurately and in the language the user uses.',
            $dsn,self::optionalString('LUMI_DATABASE_USER'),self::optionalString('LUMI_DATABASE_PASSWORD')
        );
    }
    public function inferenceEnabled(): bool {return $this->inferenceBaseUrl!==null&&$this->inferenceModel!==null;}
    public function userForBearerToken(string $token): ?string {
        $candidate=hash('sha256',$token);
        foreach ($this->apiTokens as $hash=>$userId) if (hash_equals($hash,$candidate)) return $userId;
        return null;
    }
    private static function optionalString(string $name): ?string {$v=getenv($name);return is_string($v)&&trim($v)!==''?trim($v):null;}
    private static function positiveInt(string $name,int $default): int {
        $v=getenv($name);if ($v===false||$v==='')return $default;
        if (!ctype_digit($v)||(int)$v<1)throw new RuntimeException($name.' must be a positive integer.');
        return (int)$v;
    }
}
