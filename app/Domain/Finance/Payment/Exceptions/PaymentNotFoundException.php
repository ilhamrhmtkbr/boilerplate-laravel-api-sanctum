<?php

declare(strict_types=1);

namespace App\Domain\Finance\Payment\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class PaymentNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Payment {$id} was not found.");
    }
}
