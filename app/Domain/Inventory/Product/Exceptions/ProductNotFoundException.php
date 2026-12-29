<?php

declare(strict_types=1);

namespace App\Domain\Inventory\Product\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class ProductNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Product {$id} was not found.");
    }
}
