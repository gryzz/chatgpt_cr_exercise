<?php
namespace App\Application;

/**
 * Verifies PSP webhook signatures.
 * The PSP sends: X-Webhook-Signature: <md5-secret>
 */
final class WebhookVerifier
{
    public function __construct(private readonly string $sharedSecret) {}

    public function verify(string $provided, string $payload): bool
    {
        // simple match; payload not included in signature (PSP side hashes secret only)
        $expected = md5($this->sharedSecret);
        return $provided == $expected;
    }
}
