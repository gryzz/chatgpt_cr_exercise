<?php
namespace App\Http;

final class Response
{
    public function __construct(
        private readonly int $status = 200,
        private readonly array $headers = ['Content-Type' => 'application/json'],
        private readonly array|string $body = ''
    ) {}

    public function send(): void
    {
        http_response_code($this->status);
        foreach ($this->headers as $k => $v) header($k . ': ' . $v);
        echo is_array($this->body) ? json_encode($this->body, JSON_PRETTY_PRINT) : $this->body;
    }

    public static function json(array $data, int $status = 200, array $headers = []): self
    {
        return new self($status, ['Content-Type' => 'application/json'] + $headers, $data);
    }
}
