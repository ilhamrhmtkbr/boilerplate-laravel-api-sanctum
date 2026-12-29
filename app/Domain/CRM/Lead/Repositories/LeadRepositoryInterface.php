<?php

declare(strict_types=1);

namespace App\Domain\CRM\Lead\Repositories;

use App\Domain\CRM\Lead\Entities\Lead;
use App\Domain\CRM\Lead\Exceptions\LeadNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface LeadRepositoryInterface
{
    public function findById(int $id): ?Lead;

    /** @throws LeadNotFoundException */
    public function findOrFail(int $id): Lead;

    public function save(Lead $entity): Lead;

    public function delete(Lead $entity): void;
}
