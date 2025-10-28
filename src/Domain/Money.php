<?php
namespace App\Domain;

/**
 * Very simple money object.
 * NOTE: Amount stored as float for simplicity.
 */
final class Money
{
    public function __construct(
        public readonly float $amount,
        public readonly string $currency // e.g. "EUR"
    ) {}

    public function add(Money $other): Money
    {
        // assume same currency
        return new Money($this->amount + $other->amount, $this->currency);
    }

    public function equals(Money $other): bool
    {
        return $this->currency === $other->currency && $this->amount == $other->amount;
    }

    public function __toString(): string
    {
        return sprintf('%.2f %s', $this->amount, $this->currency);
    }
}