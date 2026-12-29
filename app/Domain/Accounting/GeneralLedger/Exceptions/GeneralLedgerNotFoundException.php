<?php

declare(strict_types=1);

namespace App\Domain\Accounting\GeneralLedger\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class GeneralLedgerNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("General Ledger {$id} was not found.");
    }
}
