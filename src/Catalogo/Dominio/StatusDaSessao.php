<?php

declare(strict_types=1);
namespace Ingressos\Catalogo\Dominio;

enum StatusDaSessao: string
{
    case venda   = 'venda';
    case esgotada  = 'esgotada';
    case encerrada = 'encerrada';

    public function acceptsBuy(): bool
    {
        return $this === self::venda;
    }
}