<?php

declare(strict_types=1);

namespace App\Domain\HRM\Recruitment\Repositories;

use App\Domain\HRM\Recruitment\Entities\Recruitment;
use App\Domain\HRM\Recruitment\Exceptions\RecruitmentNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface RecruitmentRepositoryInterface
{
    public function findById(int $id): ?Recruitment;

    /** @throws RecruitmentNotFoundException */
    public function findOrFail(int $id): Recruitment;

    public function save(Recruitment $entity): Recruitment;

    public function delete(Recruitment $entity): void;
}
