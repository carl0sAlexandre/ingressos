<?php
declare(strict_types=1);
namespace Ingressos\Compartilhado\Infraestrutura;

final readonly class ResolveRoute
{
    public function __construct(
        public ?string $class,
        public ?string $function,
        public ?array $params,
        public ?string $method,
        public array $allMethodsRoute
    ) {}
}