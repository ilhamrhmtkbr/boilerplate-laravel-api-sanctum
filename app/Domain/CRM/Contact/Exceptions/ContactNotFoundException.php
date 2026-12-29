<?php

declare(strict_types=1);

namespace App\Domain\CRM\Contact\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class ContactNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Contact {$id} was not found.");
    }
}
