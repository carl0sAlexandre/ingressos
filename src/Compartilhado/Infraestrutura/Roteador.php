<?php 
namespace Ingressos\Compartilhado\Infraestrutura;

use Ingressos\Catalogo\Aplicacao\ListarEventos;
use Ingressos\Catalogo\Aplicacao\MostrarEvento;
use Ingressos\Catalogo\Infraestrutura\Http\PaginaHome;
use Ingressos\Catalogo\Infraestrutura\Http\PaginaSaude;

class Roteador
{
    private $routes = [];
    public function __construct() {
        self::get('/', PaginaHome::class, 'index');
        self::get('/saude', PaginaSaude::class , 'index');
        self::get('/eventos', ListarEventos::class, 'index');
        self::get('/eventos/{id}', MostrarEvento::class, 'show');
    }
    protected function addNewRoute(string $method, string $route, $class, string $functionController)
    {
        $this->routes[] = [
            'method' => $method,
            'route' => $route,
            'class' => $class,
            'functionController' => $functionController
        ];
    }

    public function get(string $uri, $class, string $function)
    {
        self::addNewRoute('GET', $uri, $class, $function);
    }
    public function put(string $uri, $class, string $function)
    {
        self::addNewRoute('PUT', $uri, $class, $function);
    }
    public function post(string $uri, $class, string $function)
    {
        self::addNewRoute('POST', $uri, $class, $function);
    }
    public function delete(string $uri, $class, string $function)
    {
        self::addNewRoute('DELETE', $uri, $class, $function);
    }

    public function handle(array $request)
    {
        $route = self::executeRoute($request);
        $status = self::getStatusRoute($route, $request);
        $body = [
            'status' => $status,
            'data' => ''
        ];
        if ($body['status'] == Response::STATUS_OK) {
            $class = $route->class;
            $function = $route->function;
            $instance = new $class();
            $data = $instance->$function($route->params);
            if (is_null($data)) {
                $body['status'] = Response::STATUS_NOT_FOUND;
            }
            $body['data'] = json_encode($data);
        }

        return $body;
    }

    public function executeRoute(array $request)
    {
        return self::verifyRoute($request['URI'], $request['METHOD']);
    }

    private function verifyRoute(string $url, string $method): ResolveRoute
    {
        $allMethodsRoute = [];
        foreach ($this->routes as $route) {
            preg_match_all('/\{(\w+)\}/', $route['route'], $names);
            $pattern = preg_replace('/\{\w+\}/', '([0-9]+)', $route['route']);

            if (!preg_match('@^' . $pattern . '$@', $url, $params)) {
                continue;
            }

            $allMethodsRoute[] = $route['method'];
            if ($route['method'] !== $method) {
                continue;
            }

            return new ResolveRoute(
                $route['class'],
                $route['functionController'],
                $params,
                $route['method'],
                $allMethodsRoute
            );
        }
        return new ResolveRoute(
                $route['class'],
                '',
                null,
                $route['method'],
                $allMethodsRoute
            );
    }

    public function getStatusRoute(ResolveRoute $route, $request)
    {
        $class = $route->class;
        $function = $route->function;
        $instance = new $class();

        if (!\in_array($request['METHOD'], $route->allMethodsRoute)) {
            return Response::STATUS_NOT_ALLOWED;
        }
        
        if (!method_exists($instance, $function)) {
            return Response::STATUS_NOT_FOUND;
        }

        return Response::STATUS_OK;
    }
}