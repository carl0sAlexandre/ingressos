<?php
declare(strict_types=1);

use Ingressos\Compartilhado\Infraestrutura\Bootstrap;

require_once __DIR__ . '/../vendor/autoload.php';


Bootstrap::createKernel(
    getenv('APP_VERSAO') ?: 'Desconhecida'
);