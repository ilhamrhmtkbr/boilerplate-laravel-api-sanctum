<?php

declare(strict_types=1);

namespace App\Domain\CRM\Activity\Repositories;

use App\Domain\CRM\Activity\Entities\Activity;
use App\Domain\CRM\Activity\Exceptions\ActivityNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface ActivityRepositoryInterface
{
    public function findById(int $id): ?Activity;

    /** @throws ActivityNotFoundException */
    public function findOrFail(int $id): Activity;

    public function save(Activity $entity): Activity;

    public function delete(Activity $entity): void;
}
