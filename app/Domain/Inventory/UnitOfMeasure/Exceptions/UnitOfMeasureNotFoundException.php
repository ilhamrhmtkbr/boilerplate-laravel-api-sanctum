<?php

declare(strict_types=1);

namespace App\Domain\Inventory\UnitOfMeasure\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class UnitOfMeasureNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Unit Of Measure {$id} was not found.");
    }
}
