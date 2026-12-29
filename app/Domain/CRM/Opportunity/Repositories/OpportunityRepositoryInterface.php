<?php

declare(strict_types=1);

namespace App\Domain\CRM\Opportunity\Repositories;

use App\Domain\CRM\Opportunity\Entities\Opportunity;
use App\Domain\CRM\Opportunity\Exceptions\OpportunityNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface OpportunityRepositoryInterface
{
    public function findById(int $id): ?Opportunity;

    /** @throws OpportunityNotFoundException */
    public function findOrFail(int $id): Opportunity;

    public function save(Opportunity $entity): Opportunity;

    public function delete(Opportunity $entity): void;
}
