<?php

declare(strict_types=1);

namespace App\Domain\Inventory\StockAdjustment\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class StockAdjustmentNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Stock Adjustment {$id} was not found.");
    }
}
