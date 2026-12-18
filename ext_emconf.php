<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'MCP Addons',
    'description' => 'Additional tools for the TYPO3 MCP server: a per-user MCP workspace and workspace publishing, a command for repeated scheduled publishing, and a switch for the HTTP endpoint.',
    'category' => 'be',
    'author' => 'Sven Juergens',
    'state' => 'beta',
    'version' => '0.7.0',
    'constraints' => [
        'depends' => [
            'typo3' => '13.4.0-14.3.99',
            'workspaces' => '13.4.0-14.3.99',
            'mcp_server' => '0.7.0-0.99.99',
        ],
    ],
];
