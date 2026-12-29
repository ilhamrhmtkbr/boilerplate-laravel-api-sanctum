<?php

declare(strict_types=1);

namespace App\Domain\Finance\Invoice\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class InvoiceNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Invoice {$id} was not found.");
    }
}
