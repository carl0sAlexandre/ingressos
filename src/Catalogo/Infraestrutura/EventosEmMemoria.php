<?php

declare(strict_types=1);
namespace Ingressos\Catalogo\Infraestrutura;

use Ingressos\Catalogo\Dominio\Evento;
use Ingressos\Catalogo\Dominio\Eventos;
use Ingressos\Catalogo\Dominio\Local;
use Ingressos\Catalogo\Dominio\Sessao;
use Ingressos\Catalogo\Dominio\Setor;
use Ingressos\Catalogo\Dominio\StatusDaSessao;

class EventosEmMemoria implements Eventos
{
    private array $events;

    public function __construct()
    {
        $this->events = [
            new Evento(1, 'Show Rock em Rio', new Local('Estádio', 'Rua, 123'), [
                new Sessao(1, new \DateTimeImmutable('2026-08-01 20:00:00'), StatusDaSessao::venda, [
                    new Setor('Pista', 25000),
                    new Setor('Camarote', 50000),
                ]),
            ]),
            new Evento(2, 'Show', new Local('Teatro', 'Rua , 456'), [
                new Sessao(2, new \DateTimeImmutable('2026-02-01 20:00:00'), StatusDaSessao::venda, [
                    new Setor('Pista', 24000),
                    new Setor('Camarote', 70000),
                ]),
                new Sessao(3, new \DateTimeImmutable('2026-02-10 19:00:00'), StatusDaSessao::esgotada, [
                    new Setor('Pista', 22000),
                ]),
            ]),
            new Evento(3, 'Peça de Teatro', new Local('Centro', 'Av, 979'), [
                new Sessao(4, new \DateTimeImmutable('2027-05-20 17:00:00'), StatusDaSessao::venda, [
                    new Setor('Plateia', 10000),
                    new Setor('Balcão', 12000),
                ]),
                new Sessao(5, new \DateTimeImmutable('2027-03-11 19:00:00'), StatusDaSessao::encerrada, [
                    new Setor('Plateia', 18000),
                ]),
            ]),
            new Evento(4, 'Campus Party', new Local('Shopping', 'Av, 333'), [
                new Sessao(4, new \DateTimeImmutable('2027-05-20 17:00:00'), StatusDaSessao::venda, [
                    new Setor('Camping Simples', 45000),
                    new Setor('Camping Duplo', 50000),
                ]),
            ]),
        ];
    }

    public function getAll(): array
    {
        return $this->events;
    }

    public function getById($id): ?Evento
    {
        foreach ($this->events as $event) {
            if ($event->id == $id) {
                return $event;
            }
        }
        return null;
    }

    public function getSessionById(int $sessionId): ?Sessao
    {
        foreach ($this->events as $event) {
            foreach ($event->sessions as $session) {
                if ($session->id === $sessionId) {
                    return $session;
                }
            }
        }
        return null;
    }
}