<?php
declare(strict_types=1);
namespace Ingressos\Compartilhado\Infraestrutura;

use Ingressos\Compartilhado\Infraestrutura\Container;
use Ingressos\Catalogo\Aplicacao\ListarEventos;
use Ingressos\Catalogo\Aplicacao\MostrarEvento;
use Ingressos\Catalogo\Infraestrutura\EventosEmMemoria;
use Ingressos\Catalogo\Infraestrutura\Http\PaginaHome;
use Ingressos\Catalogo\Infraestrutura\Http\PaginaSaude;
use Ingressos\Compartilhado\Infraestrutura\Response;
use Ingressos\Compartilhado\Infraestrutura\Roteador;

class Bootstrap
{
    static function createKernel(string $version): void {
        $container = new Container();
        $memoryEvents = new EventosEmMemoria();
        $container->bind(ListarEventos::class,  fn() => new ListarEventos($memoryEvents));
        $container->bind(MostrarEvento::class,  fn() => new MostrarEvento($memoryEvents));
        $container->bind(PaginaHome::class,    fn() => new PaginaHome());
        $container->bind(PaginaSaude::class,    fn() => new PaginaSaude());
        (new Response())->handle(
                (new Roteador($container))->handle(
                    (new Request()->capture($_SERVER))
                )
        );
    }
}