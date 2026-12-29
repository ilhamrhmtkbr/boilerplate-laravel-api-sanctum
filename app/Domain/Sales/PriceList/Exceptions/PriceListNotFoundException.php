<?php

declare(strict_types=1);

namespace App\Domain\Sales\PriceList\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class PriceListNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Price List {$id} was not found.");
    }
}
