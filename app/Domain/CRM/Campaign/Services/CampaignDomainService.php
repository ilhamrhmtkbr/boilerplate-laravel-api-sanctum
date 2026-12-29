<?php

declare(strict_types=1);

namespace App\Domain\CRM\Campaign\Services;

use App\Domain\CRM\Campaign\Entities\Campaign;
use App\Domain\CRM\Campaign\Repositories\CampaignRepositoryInterface;

/**
 * Aturan bisnis Campaign yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class CampaignDomainService
{
    public function __construct(
        protected readonly CampaignRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(Campaign $entity): void {}

    public function ensureCanUpdate(Campaign $entity): void {}

    public function ensureCanDelete(Campaign $entity): void {}
}
