<?php

declare(strict_types=1);

namespace App\Domain\Project\ProjectMember\Repositories;

use App\Domain\Project\ProjectMember\Entities\ProjectMember;
use App\Domain\Project\ProjectMember\Exceptions\ProjectMemberNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface ProjectMemberRepositoryInterface
{
    public function findById(int $id): ?ProjectMember;

    /** @throws ProjectMemberNotFoundException */
    public function findOrFail(int $id): ProjectMember;

    public function save(ProjectMember $entity): ProjectMember;

    public function delete(ProjectMember $entity): void;
}
