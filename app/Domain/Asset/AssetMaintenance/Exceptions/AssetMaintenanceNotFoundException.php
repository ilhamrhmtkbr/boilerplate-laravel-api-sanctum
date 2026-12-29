<?php

declare(strict_types=1);

namespace App\Domain\Asset\AssetMaintenance\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class AssetMaintenanceNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Asset Maintenance {$id} was not found.");
    }
}
