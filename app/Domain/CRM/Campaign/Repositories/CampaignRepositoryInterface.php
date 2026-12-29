<?php

declare(strict_types=1);

namespace App\Domain\CRM\Campaign\Repositories;

use App\Domain\CRM\Campaign\Entities\Campaign;
use App\Domain\CRM\Campaign\Exceptions\CampaignNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface CampaignRepositoryInterface
{
    public function findById(int $id): ?Campaign;

    /** @throws CampaignNotFoundException */
    public function findOrFail(int $id): Campaign;

    public function save(Campaign $entity): Campaign;

    public function delete(Campaign $entity): void;
}
