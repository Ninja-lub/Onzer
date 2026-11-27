<?php

const POCHETTES_BASE_URL = 'images/pochettes/';

function render(string $view, array $data = []): void
{
    extract($data);
    require __DIR__ . '/../views/view_' . $view . '.php';
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}
