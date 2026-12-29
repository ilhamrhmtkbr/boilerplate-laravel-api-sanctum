<?php

declare(strict_types=1);

namespace App\Domain\Sales\Customer\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class CustomerNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Customer {$id} was not found.");
    }
}
