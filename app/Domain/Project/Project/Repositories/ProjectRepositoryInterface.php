<?php

declare(strict_types=1);

namespace App\Domain\Project\Project\Repositories;

use App\Domain\Project\Project\Entities\Project;
use App\Domain\Project\Project\Exceptions\ProjectNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface ProjectRepositoryInterface
{
    public function findById(int $id): ?Project;

    /** @throws ProjectNotFoundException */
    public function findOrFail(int $id): Project;

    public function save(Project $entity): Project;

    public function delete(Project $entity): void;
}
