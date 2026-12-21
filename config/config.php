<?php

declare(strict_types=1);

return [
    'bearer_token' => getenv('MCP_BEARER_TOKEN') ?: null
];