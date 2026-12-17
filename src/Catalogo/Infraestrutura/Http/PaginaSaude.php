<?php

declare(strict_types=1);
namespace Ingressos\Catalogo\Infraestrutura\Http;

class PaginaSaude
{
    public function index(): array
    {
        return [
            'status' => 'ok',
            'versao' => getenv('APP_VERSAO') ?: 'versao não informada',
        ];
    }
}