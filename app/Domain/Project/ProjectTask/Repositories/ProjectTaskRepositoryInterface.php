<?php

declare(strict_types=1);

namespace App\Domain\Project\ProjectTask\Repositories;

use App\Domain\Project\ProjectTask\Entities\ProjectTask;
use App\Domain\Project\ProjectTask\Exceptions\ProjectTaskNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface ProjectTaskRepositoryInterface
{
    public function findById(int $id): ?ProjectTask;

    /** @throws ProjectTaskNotFoundException */
    public function findOrFail(int $id): ProjectTask;

    public function save(ProjectTask $entity): ProjectTask;

    public function delete(ProjectTask $entity): void;
}
