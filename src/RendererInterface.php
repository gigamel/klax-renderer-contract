<?php

declare(strict_types=1);

namespace Klax\Renderer\Contract;

interface RendererInterface
{
    /**
     * @param array<string, mixed> $vars
     */
    public function render(
        string $view,
        array $vars = [],
    ): string;
}
