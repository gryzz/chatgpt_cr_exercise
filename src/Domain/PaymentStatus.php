<?php
namespace App\Domain;

final class PaymentStatus
{
    public const CREATED   = 'created';
    public const PAID      = 'paid';
    public const REFUNDED  = 'refunded';
    public const FAILED    = 'failed';

    public static function all(): array
    {
        return [self::CREATED, self::PAID, self::REFUNDED, self::FAILED];
    }
}
