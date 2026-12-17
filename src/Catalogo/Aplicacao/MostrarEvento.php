<?php 
declare(strict_types=1);

namespace Ingressos\Catalogo\Aplicacao;

use Ingressos\Catalogo\Dominio\Evento;
use Ingressos\Catalogo\Infraestrutura\EventosEmMemoria;

class MostrarEvento
{

    private $eventos;
    public function __construct()
    {
        $this->eventos = new EventosEmMemoria();
    }

    public function show($params): ?Evento
    {
        return $this->eventos->getById($params[1]);
    }
}