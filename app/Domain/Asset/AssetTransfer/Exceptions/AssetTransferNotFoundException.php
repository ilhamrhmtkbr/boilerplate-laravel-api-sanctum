<?php

declare(strict_types=1);

namespace App\Domain\Asset\AssetTransfer\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class AssetTransferNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Asset Transfer {$id} was not found.");
    }
}
