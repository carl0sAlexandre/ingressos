<?php

declare(strict_types=1);
namespace Ingressos\Catalogo\Dominio;

final readonly class Setor
{
    public function __construct(
        public string $name,
        public int $basePrice,
    ) {}
}