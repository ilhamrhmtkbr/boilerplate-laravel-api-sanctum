<?php

declare(strict_types=1);

namespace App\Domain\Procurement\PurchaseRequest\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class PurchaseRequestNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Purchase Request {$id} was not found.");
    }
}
