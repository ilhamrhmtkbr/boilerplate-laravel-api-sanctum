<?php

declare(strict_types=1);

namespace App\Domain\HRM\Employee\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class EmployeeNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Employee {$id} was not found.");
    }
}
