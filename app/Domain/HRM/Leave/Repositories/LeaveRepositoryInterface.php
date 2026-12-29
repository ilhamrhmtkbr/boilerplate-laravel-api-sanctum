<?php

declare(strict_types=1);

namespace App\Domain\HRM\Leave\Repositories;

use App\Domain\HRM\Leave\Entities\Leave;
use App\Domain\HRM\Leave\Exceptions\LeaveNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface LeaveRepositoryInterface
{
    public function findById(int $id): ?Leave;

    /** @throws LeaveNotFoundException */
    public function findOrFail(int $id): Leave;

    public function save(Leave $entity): Leave;

    public function delete(Leave $entity): void;
}
