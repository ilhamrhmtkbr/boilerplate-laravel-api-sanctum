<?php

declare(strict_types=1);

namespace App\Domain\Project\ProjectTask\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class ProjectTaskNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Project Task {$id} was not found.");
    }
}
