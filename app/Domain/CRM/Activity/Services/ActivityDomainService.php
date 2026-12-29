<?php

declare(strict_types=1);

namespace App\Domain\CRM\Activity\Services;

use App\Domain\CRM\Activity\Entities\Activity;
use App\Domain\CRM\Activity\Repositories\ActivityRepositoryInterface;

/**
 * Aturan bisnis Activity yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class ActivityDomainService
{
    public function __construct(
        protected readonly ActivityRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(Activity $entity): void {}

    public function ensureCanUpdate(Activity $entity): void {}

    public function ensureCanDelete(Activity $entity): void {}
}
