<?php
declare(strict_types=1);

namespace src\app\models; 

class ApiResply {
    public function __construct(
        public string $status,
        public int $code,
        public string $message,
        public mixed $data = null
    ) {}

    public function toJson(): string {
        http_response_code($this->code);
        header('Content-Type: application/json; charset=utf-8');
        return json_encode($this, JSON_UNESCAPED_UNICODE);
    }
}