<?php
require_once __DIR__ . '/../public/index.php';

use App\Application\PaymentService;
use App\Infra\InMemoryIdempotencyCache;
use App\Application\WebhookVerifier;
use App\Http\WebhookController;
use App\Http\Request;

$svc = new PaymentService(new InMemoryIdempotencyCache());
$ctrl = new WebhookController(new WebhookVerifier('dev-secret'), $svc);

// Build request (bypassing signature calc)
$payload = [
    'eventId'  => 'evt_123',
    'type'     => 'payment.paid',
    'paymentId'=> 'tr_abc',
    'amount'   => ['value' => '10.00', 'currency' => 'eur'],
];
$body = json_encode($payload);

$req = new Request(['X-Webhook-Signature' => md5('dev-secret')], $body);
$resp = $ctrl->handle($req);
// Should be ok
$resp->send();
