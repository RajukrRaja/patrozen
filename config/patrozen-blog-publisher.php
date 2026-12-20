<?php

return [
    // Only a SHA-256 digest is committed. PATROZEN_BLOG_MCP_ENABLED=false disables the bridge.
    'enabled' => env('PATROZEN_BLOG_MCP_ENABLED', true),
    'token_sha256' => env('PATROZEN_BLOG_MCP_TOKEN_SHA256', 'e0f3fe31e43dbc701f1b0616b2afea070ac4536c80f5226457dcebba3a2dedb2'),
];
