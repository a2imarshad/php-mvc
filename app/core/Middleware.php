<?php

namespace Core;

abstract class Middleware
{
    abstract public function handle(): bool;

    public function redirect(string $path): void
    {
        header("Location: $path");
        exit;
    }
}