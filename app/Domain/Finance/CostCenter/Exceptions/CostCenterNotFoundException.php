<?php

declare(strict_types=1);

namespace App\Domain\Finance\CostCenter\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class CostCenterNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Cost Center {$id} was not found.");
    }
}
