<?php

declare(strict_types=1);

namespace App\Domain\Inventory\Warehouse\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class WarehouseNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Warehouse {$id} was not found.");
    }
}
