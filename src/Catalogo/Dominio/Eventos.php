<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Dominio;

interface Eventos
{
    public function getAll(): array;
    public function getById(int $id): ?Evento;
    public function getSessionById(int $sessionId): ?Sessao;
}