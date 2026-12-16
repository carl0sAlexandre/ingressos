<?php
namespace Ingressos\Compartilhado\Infraestrutura;

class Request 
{
    public static function capture( array $server): array
    {
        $request['METHOD'] = $server['REQUEST_METHOD'];
        $request['URI'] = $server['REQUEST_URI'];
       return $request;
       
    }
}