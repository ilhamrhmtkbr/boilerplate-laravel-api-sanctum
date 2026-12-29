<?php

declare(strict_types=1);

namespace App\Domain\HRM\Leave\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class LeaveNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Leave {$id} was not found.");
    }
}
