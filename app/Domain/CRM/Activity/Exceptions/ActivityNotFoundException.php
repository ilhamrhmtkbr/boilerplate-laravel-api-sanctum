<?php

declare(strict_types=1);

namespace App\Domain\CRM\Activity\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class ActivityNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Activity {$id} was not found.");
    }
}
