<?php
namespace Ingressos\Compartilhado\Infraestrutura;

class Response 
{
    private int $status;
    private string $body;
     public const int STATUS_OK = 200;
    public const int STATUS_NOT_FOUND = 404;
    public const int STATUS_NOT_ALLOWED = 405;
    public const int STATUS_SERVER_ERROR = 500;
    public function __construct() {
    }

    public function handle(array $body)
    {
        $this->status = $body['status'];
        $this->body = $body['data'];

        $viableStatusCode = [
            self::STATUS_OK,
            self::STATUS_NOT_FOUND,
            self::STATUS_NOT_ALLOWED
        ];

        if (in_array($this->status, $viableStatusCode)) {
            header('Content-Type: application/json');
            http_response_code($this->status);

            echo $this->body;
            return;
        }
        
        header('Content-Type: text/html');
        http_response_code(self::STATUS_SERVER_ERROR);
        echo json_encode($body, JSON_PRETTY_PRINT);
    }
}