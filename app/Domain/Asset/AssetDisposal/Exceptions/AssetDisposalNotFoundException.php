<?php

declare(strict_types=1);

namespace App\Domain\Asset\AssetDisposal\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class AssetDisposalNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Asset Disposal {$id} was not found.");
    }
}
