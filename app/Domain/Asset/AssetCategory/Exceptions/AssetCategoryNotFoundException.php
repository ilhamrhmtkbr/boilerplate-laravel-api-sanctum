<?php

declare(strict_types=1);

namespace App\Domain\Asset\AssetCategory\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class AssetCategoryNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Asset Category {$id} was not found.");
    }
}
