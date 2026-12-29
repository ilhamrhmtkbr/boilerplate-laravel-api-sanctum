<?php

declare(strict_types=1);

namespace App\Domain\Project\Project\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class ProjectNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Project {$id} was not found.");
    }
}
