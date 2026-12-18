<?php

declare(strict_types=1);

/*
 * This file is part of the TYPO3 extension t3_mcp_addons.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 */

namespace SvenJuergens\T3McpAddons\Middleware;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

/**
 * Switches the HTTP endpoint of the MCP server off without uninstalling it.
 *
 * Decorates the route middleware of the MCP server (see Services.yaml), which
 * answers /mcp, /mcp_upload, /mcp_oauth/* and the OAuth discovery URLs under
 * /.well-known/ before the site is resolved. Switched off, the request goes on
 * to the next middleware as if the MCP server were not installed: TYPO3
 * handles these URLs like any unknown URL, and the error handling of the site
 * answers.
 */
final class McpEndpointSwitch implements MiddlewareInterface
{
    public function __construct(
        private readonly MiddlewareInterface $mcpServerMiddleware,
    ) {}

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        if (!$this->isEndpointEnabled()) {
            return $handler->handle($request);
        }

        return $this->mcpServerMiddleware->process($request, $handler);
    }

    private function isEndpointEnabled(): bool
    {
        // Not ExtensionConfiguration::get(): for a value missing in
        // settings.php it writes the defaults of all extensions to that file,
        // from whatever request comes first. The fallback is the default of
        // ext_conf_template.txt.
        return (bool)($GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['t3_mcp_addons']['endpointEnabled'] ?? true);
    }
}
