<?php

declare(strict_types=1);

namespace App\Domain\HRM\Contract\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class ContractNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Contract {$id} was not found.");
    }
}
