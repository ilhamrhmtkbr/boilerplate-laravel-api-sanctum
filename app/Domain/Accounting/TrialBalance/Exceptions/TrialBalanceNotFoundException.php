<?php

declare(strict_types=1);

namespace App\Domain\Accounting\TrialBalance\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class TrialBalanceNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Trial Balance {$id} was not found.");
    }
}
