<?php
declare(strict_types=1);
namespace Ingressos\Compartilhado\Infraestrutura;

use Ingressos\Compartilhado\Infraestrutura\Response;
use Ingressos\Compartilhado\Infraestrutura\Roteador;

class Bootstrap
{
    static function createKernel(string $version): void {
        (new Response())->handle(
                (new Roteador())->handle(
                    (new Request()->capture($_SERVER))
                )
        );
    }
}