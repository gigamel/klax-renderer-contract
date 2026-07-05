<?php

declare(strict_types=1);

namespace Klax\Renderer\Contract;

use Psr\Http\Message\ResponseInterface;

interface ResponseRendererInterface
{
    /**
     * @param array<string, mixed> $vars
     * @param array<string, list<string>> $headers
     */
    public function render(
        string $view,
        array $vars = [],
        int $statusCode = 200,
        array $headers = [],
    ): ResponseInterface;
}
