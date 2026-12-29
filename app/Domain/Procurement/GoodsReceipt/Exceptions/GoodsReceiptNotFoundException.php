<?php

declare(strict_types=1);

namespace App\Domain\Procurement\GoodsReceipt\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class GoodsReceiptNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Goods Receipt {$id} was not found.");
    }
}
