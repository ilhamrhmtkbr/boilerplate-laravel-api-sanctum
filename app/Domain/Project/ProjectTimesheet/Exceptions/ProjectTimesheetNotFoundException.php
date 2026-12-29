<?php

declare(strict_types=1);

namespace App\Domain\Project\ProjectTimesheet\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class ProjectTimesheetNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Project Timesheet {$id} was not found.");
    }
}
