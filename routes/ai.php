<?php

declare(strict_types=1);

use App\Mcp\Servers\UserServer;
use Laravel\Mcp\Facades\Mcp;

Mcp::web('/mcp/user', UserServer::class);

// Mcp::web('/mcp/user', UserServer::class)
//     ->middleware(['auth:sanctum']);