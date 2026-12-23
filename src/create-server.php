<?php

declare(strict_types=1);

require_once __DIR__ . '/Tools/CalculatorTools.php';
require_once __DIR__ . '/Tools/ApiTools.php';

use Mcp\Server\Server;

use Mcp\Server\Session\FileSessionStore;

$server = Server::builder()

    ->setServerInfo(
        'SG PHP MCP Server',
        '1.0.0'
    )

    ->setSession(new FileSessionStore(__DIR__ . '/../sessions'))


    ->addTool(
        handler: [CalculatorTools::class, 'calculateEmi'],
        name: 'calculate_emi',
        description: 'Calculate monthly EMI, total payment and total interest for a loan.'
    )

    ->addTool(
        handler: [CalculatorTools::class, 'calculatePercentage'],
        name: 'calculate_percentage',
        description: 'Calculate a percentage of a given amount.'
    )

    ->addTool(
        handler: [CalculatorTools::class, 'calculateAge'],
        name: 'calculate_age',
        description: 'Calculate age using date of birth in YYYY-MM-DD format.'
    )


    ->addTool(
        handler: [ApiTools::class, 'getPosts'],
        name: 'get_posts',
        description: 'Fetch all posts from JSONPlaceholder.'
    )

    ->addTool(
        handler: [ApiTools::class, 'getPost'],
        name: 'get_post',
        description: 'Fetch a particular post using its ID.'
    )

    ->addTool(
        handler: [ApiTools::class, 'getUsers'],
        name: 'get_users',
        description: 'Fetch all users from JSONPlaceholder.'
    )

    ->addTool(
        handler: [ApiTools::class, 'getUser'],
        name: 'get_user',
        description: 'Fetch a particular user using their ID.'
    )

    ->addTool(
        handler: [ApiTools::class, 'getUserPosts'],
        name: 'get_user_posts',
        description: 'Fetch posts for a particular user.'
    )

    ->addTool(
        handler: [ApiTools::class, 'getComments'],
        name: 'get_comments',
        description: 'Fetch comments for a particular post.'
    )

    ->build();

return $server;