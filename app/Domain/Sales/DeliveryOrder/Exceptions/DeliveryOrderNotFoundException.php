<?php

declare(strict_types=1);

namespace App\Domain\Sales\DeliveryOrder\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class DeliveryOrderNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Delivery Order {$id} was not found.");
    }
}
