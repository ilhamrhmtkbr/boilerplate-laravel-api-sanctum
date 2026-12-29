<?php

declare(strict_types=1);

namespace App\Domain\Sales\SalesOrderItem\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class SalesOrderItemNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Sales Order Item {$id} was not found.");
    }
}
