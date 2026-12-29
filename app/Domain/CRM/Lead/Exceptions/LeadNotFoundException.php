<?php

declare(strict_types=1);

namespace App\Domain\CRM\Lead\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class LeadNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Lead {$id} was not found.");
    }
}
