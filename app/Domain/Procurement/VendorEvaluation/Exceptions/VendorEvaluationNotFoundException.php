<?php

declare(strict_types=1);

namespace App\Domain\Procurement\VendorEvaluation\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class VendorEvaluationNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Vendor Evaluation {$id} was not found.");
    }
}
