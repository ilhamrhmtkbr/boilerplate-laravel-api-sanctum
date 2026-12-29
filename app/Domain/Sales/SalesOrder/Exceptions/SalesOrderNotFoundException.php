<?php

declare(strict_types=1);

namespace App\Domain\Sales\SalesOrder\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class SalesOrderNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Sales Order {$id} was not found.");
    }
}
