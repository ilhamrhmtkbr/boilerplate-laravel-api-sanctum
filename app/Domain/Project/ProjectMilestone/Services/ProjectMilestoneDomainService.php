<?php

declare(strict_types=1);

namespace App\Domain\Project\ProjectMilestone\Services;

use App\Domain\Project\ProjectMilestone\Entities\ProjectMilestone;
use App\Domain\Project\ProjectMilestone\Repositories\ProjectMilestoneRepositoryInterface;

/**
 * Aturan bisnis Project Milestone yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class ProjectMilestoneDomainService
{
    public function __construct(
        protected readonly ProjectMilestoneRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(ProjectMilestone $entity): void {}

    public function ensureCanUpdate(ProjectMilestone $entity): void {}

    public function ensureCanDelete(ProjectMilestone $entity): void {}
}
