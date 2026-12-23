<?php
declare(strict_types=1);
use LumiMini\API\ApiKernel;
use LumiMini\Cognitive\OpenAiCompatibleChatModel;
use LumiMini\Cognitive\Orchestrator;
use LumiMini\Context\ContextBuilder;
use LumiMini\Inference\PythonInferenceProvider;
use LumiMini\Memory\ConversationStore;
use LumiMini\Memory\PostgresConversationStore;
use LumiMini\Router\IntentRouter;
use LumiMini\Runtime\Config;
use LumiMini\Runtime\StreamHttpTransport;
use LumiMini\Safety\SafetyPolicy;
use Throwable;
require dirname(__DIR__).'/vendor/autoload.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');
if (($_SERVER['REQUEST_METHOD']??'GET')==='GET'&&(parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)?:'/')==='/health') {
    http_response_code(200);echo json_encode(['status'=>'ok','engine'=>'lumi-mini-php-core'],JSON_UNESCAPED_SLASHES);exit;
}
try {
    $config=Config::fromEnvironment();
    if ($config->databaseDsn!==null) {
        $database=new PDO($config->databaseDsn,$config->databaseUser,$config->databasePassword,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
        $conversations=new PostgresConversationStore($database);
    } else {
        $directory=dirname($config->databasePath);
        if (!is_dir($directory)&&!mkdir($directory,0700,true)&&!is_dir($directory)) throw new RuntimeException('Unable to create SQLite storage directory.');
        $database=new PDO('sqlite:'.$config->databasePath);
        $database->exec('PRAGMA journal_mode = WAL');$database->exec('PRAGMA synchronous = NORMAL');
        $conversations=new ConversationStore($database);
    }
    if (($_SERVER['REQUEST_METHOD']??'GET')==='GET'&&(parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)?:'/')==='/ready') {
        $database->query('SELECT 1')->fetchColumn();
        http_response_code(200);echo json_encode(['status'=>'ready','database'=>'ok','inference_configured'=>$config->inferenceEnabled()],JSON_UNESCAPED_SLASHES);exit;
    }
    $inference=$config->inferenceEnabled()
        ?new OpenAiCompatibleChatModel($config->inferenceBaseUrl,$config->inferenceModel,$config->inferenceApiKey,$config->inferenceTimeoutSeconds,new StreamHttpTransport())
        :new PythonInferenceProvider(getenv('LUMI_INFERENCE_URL')?:'',getenv('LUMI_INFERENCE_TOKEN')?:'',(int)(getenv('LUMI_INFERENCE_TIMEOUT')?:45));
    $kernel=new ApiKernel($config,$conversations,new Orchestrator(new IntentRouter(),$inference),new SafetyPolicy(),new ContextBuilder());
    $result=$kernel->handle($_SERVER['REQUEST_METHOD']??'GET',parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)?:'/',array_merge(function_exists('getallheaders')?getallheaders():[],isset($_SERVER['HTTP_AUTHORIZATION'])?['Authorization'=>$_SERVER['HTTP_AUTHORIZATION']]:[]),file_get_contents('php://input',false,null,0,65537)?:'');
} catch (Throwable $error) {
    error_log('Lumi Mini service initialization failed: '.$error::class);
    $result=['status'=>503,'body'=>['error'=>'service_unavailable']];
}
http_response_code($result['status']);
echo json_encode($result['body'],JSON_UNESCAPED_SLASHES|JSON_INVALID_UTF8_SUBSTITUTE);
