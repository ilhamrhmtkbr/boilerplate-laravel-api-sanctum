<?php

declare(strict_types=1);

namespace App\Domain\CRM\FollowUp\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class FollowUpNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Follow Up {$id} was not found.");
    }
}
