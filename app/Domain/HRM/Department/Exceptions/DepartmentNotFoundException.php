<?php

declare(strict_types=1);

namespace App\Domain\HRM\Department\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class DepartmentNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Department {$id} was not found.");
    }
}
