<?php


class EventosEmMemoria implements Eventos
{
    private array $eventos;

    public function __construct()
    {
        $this->eventos = [
            new Evento(1, 'Show Rock em Rio', new Local('Estádio', 'Rua, 123'), [
                new Sessao(1, new \DateTimeImmutable('2026-08-01 20:00:00'), StatusDaSessao::AhVenda, [
                    new Setor('Pista', 25000),
                    new Setor('Camarote', 50000),
                ]),
            ]),
            new Evento(2, 'Charlie Brown Jr', new Local('Teatro Municipal', 'Rua dos Malucos, 123'), [
                new Sessao(2, new \DateTimeImmutable('2026-12-19 20:00:00'), StatusDaSessao::AhVenda, [
                    new Setor('Pista', 25000),
                    new Setor('Camarote', 50000),
                ]),
                new Sessao(3, new \DateTimeImmutable('2026-12-20 20:00:00'), StatusDaSessao::Esgotada, [
                    new Setor('Pista', 25000),
                ]),
            ]),
            new Evento(3, 'Peça de Teatro', new Local('Centro Cultural', 'Av. Paulista, 900'), [
                new Sessao(4, new \DateTimeImmutable('2027-01-10 19:00:00'), StatusDaSessao::AhVenda, [
                    new Setor('Plateia', 12000),
                    new Setor('Balcão', 18000),
                ]),
                new Sessao(5, new \DateTimeImmutable('2027-01-11 19:00:00'), StatusDaSessao::Encerrada, [
                    new Setor('Plateia', 12000),
                ]),
                new Sessao(6, new \DateTimeImmutable('2027-01-12 19:00:00'), StatusDaSessao::AhVenda, [
                    new Setor('Plateia', 12000),
                ]),
            ]),
        ];
    }

    public function getAll(): array
    {
        return $this->eventos;
    }

    public function getById(int $id): ?Evento
    {
        foreach ($this->eventos as $evento) {
            if ($evento->id === $id) {
                return $evento;
            }
        }
        return null;
    }

    public function getSessionById(int $sessaoId): ?Sessao
    {
        foreach ($this->eventos as $evento) {
            foreach ($evento->sessoes as $sessao) {
                if ($sessao->id === $sessaoId) {
                    return $sessao;
                }
            }
        }
        return null;
    }
}