<?php

declare(strict_types=1);

namespace App\Domain\Accounting\ClosingEntry\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class ClosingEntryNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Closing Entry {$id} was not found.");
    }
}
