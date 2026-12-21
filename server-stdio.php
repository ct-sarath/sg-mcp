<?php

// This is for claude desktop

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use Mcp\Server\Transport\StdioTransport;

$server = require __DIR__ . '/src/create-server.php';

$transport = new StdioTransport();

$status = $server->run($transport);

exit($status);