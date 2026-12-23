<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/vendor/autoload.php';

use Dotenv\Dotenv;
use Sg\PhpMongo\Database;

$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

use Http\Discovery\Psr17Factory;
use Laminas\HttpHandlerRunner\Emitter\SapiEmitter;
use Mcp\Server\Transport\StreamableHttpTransport;


$expectedToken = $_ENV['TOKEN'];

if (!$expectedToken) {
    http_response_code(500);
    exit('TOKEN is not configured.');
}


$headers = function_exists('getallheaders')
    ? getallheaders()
    : [];

$authorization = $headers['Authorization']
    ?? $headers['authorization']
    ?? $_SERVER['HTTP_AUTHORIZATION']
    ?? '';


if (!hash_equals('Bearer ' . $expectedToken, $authorization)) {

    http_response_code(401);

    header('Content-Type: application/json');

    echo json_encode([
        'error' => 'Unauthorized',
        'message' => 'Invalid or missing Bearer token.'
    ]);

    exit;
}

$request = (new Psr17Factory())->createServerRequestFromGlobals();


$server = require dirname(__DIR__) . '/src/create-server.php';


$transport = new StreamableHttpTransport($request);

$response = $server->run($transport);

$emitter = new SapiEmitter();

$emitter->emit($response);