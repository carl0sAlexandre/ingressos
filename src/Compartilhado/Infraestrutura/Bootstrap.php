<?php
declare(strict_types=1);

namespace Src\Compartilhado\Infraestrutura\Bootstrap;

use Response;

function createKernel(string $version) {
    $resposta = new Response();
    $resposta = $resposta->init($_SERVER['REQUEST_URI'], $version);
    http_response_code($resposta['status']);
    echo json_encode($resposta['body'], JSON_PRETTY_PRINT);
    return new Response();
}