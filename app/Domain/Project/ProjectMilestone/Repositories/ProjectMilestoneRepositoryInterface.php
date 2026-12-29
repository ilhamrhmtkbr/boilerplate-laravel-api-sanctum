<?php

declare(strict_types=1);

namespace App\Domain\Project\ProjectMilestone\Repositories;

use App\Domain\Project\ProjectMilestone\Entities\ProjectMilestone;
use App\Domain\Project\ProjectMilestone\Exceptions\ProjectMilestoneNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface ProjectMilestoneRepositoryInterface
{
    public function findById(int $id): ?ProjectMilestone;

    /** @throws ProjectMilestoneNotFoundException */
    public function findOrFail(int $id): ProjectMilestone;

    public function save(ProjectMilestone $entity): ProjectMilestone;

    public function delete(ProjectMilestone $entity): void;
}
