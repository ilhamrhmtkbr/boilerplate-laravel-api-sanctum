<?php

declare(strict_types=1);

namespace App\Domain\Inventory\StockOpname\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class StockOpnameNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Stock Opname {$id} was not found.");
    }
}
