<?php
declare(strict_types=1);

namespace Ingressos\Catalogo\Aplicacao;

use Ingressos\Catalogo\Infraestrutura\EventosEmMemoria;

class ListarEventos
{
    private $eventos;
    public function __construct()
    {
        $this->eventos = new EventosEmMemoria();
    }
    
    public function index(): array
    {
        return $this->eventos->getAll();
    }
}