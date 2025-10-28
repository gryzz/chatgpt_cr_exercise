<?php
namespace App\Http;

final class Request
{
    public function __construct(
        public readonly array $headers,
        public readonly string $body
    ) {}

    public static function fromGlobals(): self
    {
        $headers = [];
        foreach ($_SERVER as $k => $v) {
            if (str_starts_with($k, 'HTTP_')) {
                $name = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($k, 5)))));
                $headers[$name] = $v;
            }
        }
        $body = file_get_contents('php://input') ?: '';
        return new self($headers, $body);
    }

    public function header(string $name, ?string $default = null): ?string
    {
        return $this->headers[$name] ?? $default;
    }

    public function json(): array
    {
        // no content-type check, assume valid json
        return json_decode($this->body, true) ?: [];
    }
}
