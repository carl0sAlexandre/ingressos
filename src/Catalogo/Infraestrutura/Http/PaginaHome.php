<?php

declare(strict_types=1);
namespace Ingressos\Catalogo\Infraestrutura\Http;

class PaginaHome
{
    public function index(): array {
        return [
            'message' => 'Bem-vindo Sistema web de ingressos',
        ];
    }
}