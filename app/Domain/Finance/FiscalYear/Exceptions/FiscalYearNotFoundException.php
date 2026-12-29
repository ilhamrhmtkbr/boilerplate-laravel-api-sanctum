<?php

declare(strict_types=1);

namespace App\Domain\Finance\FiscalYear\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class FiscalYearNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Fiscal Year {$id} was not found.");
    }
}
