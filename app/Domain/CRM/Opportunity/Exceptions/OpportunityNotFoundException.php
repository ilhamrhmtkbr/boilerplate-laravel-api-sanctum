<?php

declare(strict_types=1);

namespace App\Domain\CRM\Opportunity\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class OpportunityNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Opportunity {$id} was not found.");
    }
}
