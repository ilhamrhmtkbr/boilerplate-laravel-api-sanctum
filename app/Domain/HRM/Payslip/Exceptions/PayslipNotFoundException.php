<?php

declare(strict_types=1);

namespace App\Domain\HRM\Payslip\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class PayslipNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Payslip {$id} was not found.");
    }
}
