<?php

declare(strict_types=1);

namespace App\Domain\Project\ProjectMember\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class ProjectMemberNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Project Member {$id} was not found.");
    }
}
