<?php

declare(strict_types=1);

namespace App\Domain\Procurement\PurchaseOrderItem\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class PurchaseOrderItemNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Purchase Order Item {$id} was not found.");
    }
}
