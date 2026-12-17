<?php

declare(strict_types=1);
namespace Ingressos\Compartilhado\Infraestrutura;

class Container
{
    private array $bindings = [];

    public function bind(string $class, callable $instance): void
    {
        $this->bindings[$class] = $instance;
    }
    
    public function make(string $class): object
    {
        if (!isset($this->bindings[$class]) && !empty($this->bindings[$class])) {
            throw new \RuntimeException("Erro ao buscar a classe {$class}. Class sem bind ou não existe");
        }

        return $this->bindings[$class]();
    }
}