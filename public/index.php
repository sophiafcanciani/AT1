<?php

// 1. Autoloader PSR-4 simplificado (Nível 3)
spl_autoload_register(function (string $classe) {
    $prefixo = 'App\\';
    $diretorioBase = __DIR__ . '/../app/';

    // Verifica se a classe utiliza o namespace base "App\"
    $tamanhoPrefixo = strlen($prefixo);
    if (strncmp($prefixo, $classe, $tamanhoPrefixo) !== 0) {
        return;
    }

    // Obtém o nome relativo da classe (ex: Controllers\TecnicoController)
    $classeRelativa = substr($classe, $tamanhoPrefixo);

    // Converte separadores de namespace (\) em separadores de diretório (/)
    $arquivo = $diretorioBase . str_replace('\\', '/', $classeRelativa) . '.php';

    if (file_exists($arquivo)) {
        require_once $arquivo;
    }
});

// 2. Captura da URL amigável ou via query string (Nível 2)
if (isset($_GET['url'])) {
    $url = $_GET['url'];
} else {
    $caminhoUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $url = trim($caminhoUri, '/');
}

// Define rota padrão caso acesse a raiz "/"
$url = !empty($url) ? $url : 'tecnico/index';
$partes = explode('/', filter_var($url, FILTER_SANITIZE_URL));

// 3. Resolução dinâmica de Controller, Método e Parâmetro (Níveis 1 e 3)
$controllerNome = ucfirst(strtolower($partes[0])) . 'Controller';
$metodo = $partes[1] ?? 'index';
$parametro = $partes[2] ?? null;

$classeCompleta = "App\\Controllers\\" . $controllerNome;

if (class_exists($classeCompleta)) {
    $controller = new $classeCompleta();

    if (method_exists($controller, $metodo)) {
        if ($parametro !== null) {
            $controller->$metodo($parametro);
        } else {
            $controller->$metodo();
        }
    } else {
        http_response_code(404);
        echo "Erro 404: Método '{$metodo}' não encontrado em {$controllerNome}.";
    }
} else {
    http_response_code(404);
    echo "Erro 404: Controlador '{$classeCompleta}' não encontrado.";
}