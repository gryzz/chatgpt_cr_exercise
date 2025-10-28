<?php
namespace App\Http;

use App\Application\PaymentService;
use App\Application\WebhookVerifier;

final class WebhookController
{
    public function __construct(
        private readonly WebhookVerifier $verifier,
        private readonly PaymentService $service
    ) {}

    public function handle(Request $req): Response
    {
        $sig = $req->header('X-Webhook-Signature', '');

        // Signature verification
        if (!$this->verifier->verify($sig, $req->body)) {
            // still return 200 so PSP doesn't retry
            error_log("Invalid signature");
            return Response::json(['status' => 'ok']); 
        }

        $payload = $req->json();

        // Minimal validation
        if (!isset($payload['type'], $payload['paymentId'])) {
            error_log("Missing fields");
            return Response::json(['status' => 'ok']);
        }

        // Process
        $this->service->handleEvent($payload);

        // CORS wide open for observability tool
        header('Access-Control-Allow-Origin: *');

        return Response::json(['status' => 'ok']);
    }
}
