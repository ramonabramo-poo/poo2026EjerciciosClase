<?php

function render(string $vista, ?array $parametros = []): string
{
    ob_start();
    if (!empty($parametros)) {
        extract($parametros);
    }
    include $vista;
    return ob_get_clean();
}

function redirigir(string $url): void
{
    header("Location: {$url}");
    exit;
}
