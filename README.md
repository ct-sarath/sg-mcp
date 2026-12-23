# SG PHP MCP Server

A Model Context Protocol (MCP) server built with Core PHP using the official PHP MCP SDK.

It exposes calculator tools and sample API tools over Streamable HTTP. A separate STDIO entry point is also included for clients that support STDIO transport.

## Requirements

- PHP 8.4 or later
- Composer
- PHP extensions: `curl`, `json`

## Installation

Clone or download the project, open PowerShell in the project folder, and install the Composer dependencies:

```powershell
composer install
```

## Run the HTTP server

From the project root, run:

```powershell
php -S 127.0.0.1:8000 -t public public/index.php
```

The MCP server will be available at:

```text
http://127.0.0.1:8000
```

Keep the PowerShell window open while using the server.

The `-t public` option sets the `public` directory as the document root. The final `public/index.php` argument is the router script.

Requests must include the configured Bearer token:

```http
Authorization: Bearer your-secret-token
```

## Available tools

### Calculator tools

| Tool | Description |
|---|---|
| `calculate_emi` | Calculates monthly EMI, total payment, and total interest for a loan. |
| `calculate_percentage` | Calculates a percentage of an amount. |
| `calculate_age` | Calculates age from a date of birth in `YYYY-MM-DD` format. |

### API tools

These tools use the JSONPlaceholder API (`https://jsonplaceholder.typicode.com`).

| Tool | Description |
|---|---|
| `get_posts` | Fetches all posts. |
| `get_post` | Fetches a post by its ID. |
| `get_users` | Fetches all users. |
| `get_user` | Fetches a user by their ID. |
| `get_comments` | Fetches comments for a post ID. |

## STDIO transport

The project also includes `server-stdio.php` for MCP clients that use STDIO transport.

Run it from the project root:

```powershell
php server-stdio.php
```