<?php

declare(strict_types=1);
namespace Ingressos\Catalogo\Dominio;

final readonly class Sessao
{
    public function __construct(
        public int $id,
        public \DateTimeImmutable $date,
        public StatusDaSessao $status,
        public array $sectors,
    ) {}
}