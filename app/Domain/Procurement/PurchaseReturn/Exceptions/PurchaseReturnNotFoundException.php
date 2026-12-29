<?php

declare(strict_types=1);

namespace App\Domain\Procurement\PurchaseReturn\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class PurchaseReturnNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Purchase Return {$id} was not found.");
    }
}
