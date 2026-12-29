<?php

declare(strict_types=1);

namespace App\Domain\Procurement\PurchaseOrder\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class PurchaseOrderNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Purchase Order {$id} was not found.");
    }
}
