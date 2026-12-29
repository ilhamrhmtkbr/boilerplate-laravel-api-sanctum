<?php

declare(strict_types=1);

namespace App\Domain\HRM\Training\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class TrainingNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Training {$id} was not found.");
    }
}
