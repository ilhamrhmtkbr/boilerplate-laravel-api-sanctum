<?php

declare(strict_types=1);

namespace App\Domain\Sales\SalesReturn\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class SalesReturnNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Sales Return {$id} was not found.");
    }
}
