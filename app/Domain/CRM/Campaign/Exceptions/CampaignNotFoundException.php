<?php

declare(strict_types=1);

namespace App\Domain\CRM\Campaign\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class CampaignNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Campaign {$id} was not found.");
    }
}
