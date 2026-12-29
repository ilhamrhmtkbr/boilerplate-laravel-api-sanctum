<?php

declare(strict_types=1);

namespace App\Domain\Asset\Asset\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class AssetNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Asset {$id} was not found.");
    }
}
