<?php
declare(strict_types=1);
use function Src\Compartilhado\Infraestrutura\Bootstrap\createKernel;

require_once './vendor/autoload.php';

$kernel = createKernel(
    getenv('APP_VERSAO') ?: 'Desconhecida'
); 

// $kernel->handle(Request::capture($_SERVER))->send();