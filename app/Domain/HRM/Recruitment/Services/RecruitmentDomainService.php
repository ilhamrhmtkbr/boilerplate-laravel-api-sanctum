<?php

declare(strict_types=1);

namespace App\Domain\HRM\Recruitment\Services;

use App\Domain\HRM\Recruitment\Entities\Recruitment;
use App\Domain\HRM\Recruitment\Repositories\RecruitmentRepositoryInterface;

/**
 * Aturan bisnis Recruitment yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class RecruitmentDomainService
{
    public function __construct(
        protected readonly RecruitmentRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(Recruitment $entity): void {}

    public function ensureCanUpdate(Recruitment $entity): void {}

    public function ensureCanDelete(Recruitment $entity): void {}
}
