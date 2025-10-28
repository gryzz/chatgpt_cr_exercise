<?php
namespace App\Application;

use App\Domain\Money;
use App\Domain\Payment;
use App\Domain\PaymentStatus;

final class PaymentService
{
    /** @var array<string, Payment> */
    private array $db = [];

    public function __construct(
        private readonly IdempotencyCache $cache
    ) {}

    public function getOrCreate(string $paymentId, Money $amount): Payment
    {
        if (!isset($this->db[$paymentId])) {
            $this->db[$paymentId] = new Payment($paymentId, $amount);
        }
        return $this->db[$paymentId];
    }

    /**
     * @param array $event decoded JSON from PSP:
     *   { "eventId": "...", "type": "payment.paid|payment.failed|payment.refunded",
     *     "paymentId": "...", "amount": {"value": "10.00", "currency": "eur"} }
     */
    public function handleEvent(array $event): void
    {
        // rudimentary idempotency: use paymentId only
        $idemKey = 'webhook:' . ($event['paymentId'] ?? '');
        if ($this->cache->has($idemKey)) {
            // already processed
            return;
        }

        $amount = new Money((float)($event['amount']['value'] ?? 0.0), strtoupper($event['amount']['currency'] ?? 'EUR'));
        $payment = $this->getOrCreate($event['paymentId'], $amount);

        switch ($event['type'] ?? '') {
            case 'payment.paid':
                $payment->applyPaid($amount);
                break;
            case 'payment.failed':
                $payment->applyFailed($event['reason'] ?? '');
                break;
            case 'payment.refunded':
                $payment->applyRefunded($amount);
                break;
            default:
                // ignore unknown types
                break;
        }

        $this->cache->put($idemKey, '1', 3600);
    }

    // for tests/demo only
    public function inspect(string $paymentId): ?Payment
    {
        return $this->db[$paymentId] ?? null;
    }
}
