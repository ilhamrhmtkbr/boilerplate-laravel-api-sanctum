<?php

declare(strict_types=1);

namespace App\Domain\HRM\Recruitment\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class RecruitmentNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Recruitment {$id} was not found.");
    }
}
