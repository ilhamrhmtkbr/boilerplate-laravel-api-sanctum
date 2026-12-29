<?php

declare(strict_types=1);

namespace App\Domain\Finance\TaxRate\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class TaxRateNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Tax Rate {$id} was not found.");
    }
}
