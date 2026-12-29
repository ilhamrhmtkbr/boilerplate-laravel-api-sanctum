<?php

declare(strict_types=1);

namespace App\Domain\Inventory\ProductCategory\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class ProductCategoryNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Product Category {$id} was not found.");
    }
}
