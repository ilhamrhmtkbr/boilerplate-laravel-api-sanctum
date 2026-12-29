<?php

declare(strict_types=1);

namespace App\Domain\Project\ProjectTimesheet\Repositories;

use App\Domain\Project\ProjectTimesheet\Entities\ProjectTimesheet;
use App\Domain\Project\ProjectTimesheet\Exceptions\ProjectTimesheetNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface ProjectTimesheetRepositoryInterface
{
    public function findById(int $id): ?ProjectTimesheet;

    /** @throws ProjectTimesheetNotFoundException */
    public function findOrFail(int $id): ProjectTimesheet;

    public function save(ProjectTimesheet $entity): ProjectTimesheet;

    public function delete(ProjectTimesheet $entity): void;
}
