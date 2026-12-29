<?php

declare(strict_types=1);

namespace App\Domain\Inventory\StockMovement\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class StockMovementNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Stock Movement {$id} was not found.");
    }
}
