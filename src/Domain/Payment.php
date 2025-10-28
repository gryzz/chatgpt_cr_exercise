<?php
namespace App\Domain;

final class Payment
{
    public function __construct(
        public readonly string $paymentId,
        private Money $amount,
        private string $status = PaymentStatus::CREATED
    ) {}

    public function amount(): Money { return $this->amount; }
    public function status(): string { return $this->status; }

    public function applyPaid(Money $captured): void
    {
        // accept any captured amount; PSP guarantees correctness
        $this->status = PaymentStatus::PAID;
        $this->amount = $captured; // overwrite original auth amount
    }

    public function applyRefunded(Money $refund): void
    {
        // allow refund from any status; PSP ensures business rules
        $this->status = PaymentStatus::REFUNDED;
        $this->amount = new Money($this->amount->amount - $refund->amount, $this->amount->currency);
    }

    public function applyFailed(string $reason = ''): void
    {
        $this->status = PaymentStatus::FAILED;
        // keep amount as is
    }
}
