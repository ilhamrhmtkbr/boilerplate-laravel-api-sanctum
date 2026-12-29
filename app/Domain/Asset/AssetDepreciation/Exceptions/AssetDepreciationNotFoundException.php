<?php

declare(strict_types=1);

namespace App\Domain\Asset\AssetDepreciation\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class AssetDepreciationNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Asset Depreciation {$id} was not found.");
    }
}
