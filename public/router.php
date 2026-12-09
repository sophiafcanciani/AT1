<?php

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Se o arquivo físico existir dentro de /public (ex: style.css, logo.png), entrega diretamente
if ($uri !== '/' && file_exists(__DIR__ . $uri)) {
    return false;
}

// Caso contrário, repassa a requisição para o Front Controller
require_once __DIR__ . '/index.php';