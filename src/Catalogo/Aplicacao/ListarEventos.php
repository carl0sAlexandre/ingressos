<?php
declare(strict_types=1);

namespace Ingressos\Catalogo\Aplicacao;

use Ingressos\Catalogo\Infraestrutura\EventosEmMemoria;

class ListarEventos
{
    public function __construct(private EventosEmMemoria $eventos)
    {}
    
    public function index(): array
    {
        return $this->eventos->getAll();
    }
}