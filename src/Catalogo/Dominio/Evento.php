<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Dominio;

final readonly class Evento
{
    public function __construct(
        public int $id,
        public string $name,
        public Local $location,
        public array $sessions,
    ) {}
}