<?php

declare(strict_types=1);

namespace App\Domain\HRM\PerformanceReview\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class PerformanceReviewNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Performance Review {$id} was not found.");
    }
}
