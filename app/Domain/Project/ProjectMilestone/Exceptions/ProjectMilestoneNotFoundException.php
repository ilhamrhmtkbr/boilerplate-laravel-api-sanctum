<?php

declare(strict_types=1);

namespace App\Domain\Project\ProjectMilestone\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class ProjectMilestoneNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Project Milestone {$id} was not found.");
    }
}
