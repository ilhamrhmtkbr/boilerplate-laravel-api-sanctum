<?php

declare(strict_types=1);

namespace App\Domain\HRM\Attendance\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class AttendanceNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Attendance {$id} was not found.");
    }
}
