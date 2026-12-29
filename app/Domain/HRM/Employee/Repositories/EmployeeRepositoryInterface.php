<?php

declare(strict_types=1);

namespace App\Domain\HRM\Employee\Repositories;

use App\Domain\HRM\Employee\Entities\Employee;
use App\Domain\HRM\Employee\Exceptions\EmployeeNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface EmployeeRepositoryInterface
{
    public function findById(int $id): ?Employee;

    /** @throws EmployeeNotFoundException */
    public function findOrFail(int $id): Employee;

    public function save(Employee $entity): Employee;

    public function delete(Employee $entity): void;
}
