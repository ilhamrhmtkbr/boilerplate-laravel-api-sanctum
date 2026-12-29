<?php

declare(strict_types=1);

namespace App\Domain\Procurement\Vendor\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class VendorNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Vendor {$id} was not found.");
    }
}
