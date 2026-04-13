<?php

declare(strict_types=1);

namespace App\Http;

final class Router
{
    /** @var array<string, callable> */
    private array $get = [];

    /** @var array<string, callable> */
    private array $post = [];

    public function get(string $route, callable $handler): void
    {
        $this->get[$route] = $handler;
    }

    public function post(string $route, callable $handler): void
    {
        $this->post[$route] = $handler;
    }

    public function dispatch(string $route, string $method): mixed
    {
        $method = strtoupper($method);
        $map = $method === 'POST' ? $this->post : $this->get;

        if (!isset($map[$route])) {
            return null;
        }

        return ($map[$route])();
    }
}

