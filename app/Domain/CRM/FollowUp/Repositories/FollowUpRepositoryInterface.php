<?php

declare(strict_types=1);

namespace App\Domain\CRM\FollowUp\Repositories;

use App\Domain\CRM\FollowUp\Entities\FollowUp;
use App\Domain\CRM\FollowUp\Exceptions\FollowUpNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface FollowUpRepositoryInterface
{
    public function findById(int $id): ?FollowUp;

    /** @throws FollowUpNotFoundException */
    public function findOrFail(int $id): FollowUp;

    public function save(FollowUp $entity): FollowUp;

    public function delete(FollowUp $entity): void;
}
