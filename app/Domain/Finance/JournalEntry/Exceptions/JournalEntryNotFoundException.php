<?php

declare(strict_types=1);

namespace App\Domain\Finance\JournalEntry\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class JournalEntryNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Journal Entry {$id} was not found.");
    }
}
