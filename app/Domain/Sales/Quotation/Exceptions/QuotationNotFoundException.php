<?php

declare(strict_types=1);

namespace App\Domain\Sales\Quotation\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class QuotationNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Quotation {$id} was not found.");
    }
}
