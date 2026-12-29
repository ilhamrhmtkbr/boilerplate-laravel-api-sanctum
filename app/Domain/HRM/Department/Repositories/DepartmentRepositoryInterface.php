<?php

declare(strict_types=1);

namespace App\Domain\HRM\Department\Repositories;

use App\Domain\HRM\Department\Entities\Department;
use App\Domain\HRM\Department\Exceptions\DepartmentNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface DepartmentRepositoryInterface
{
    public function findById(int $id): ?Department;

    /** @throws DepartmentNotFoundException */
    public function findOrFail(int $id): Department;

    public function save(Department $entity): Department;

    public function delete(Department $entity): void;
}
