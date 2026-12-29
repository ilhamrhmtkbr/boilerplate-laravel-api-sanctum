<?php

declare(strict_types=1);

namespace App\Domain\HRM\Payroll\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class PayrollNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Payroll {$id} was not found.");
    }
}
