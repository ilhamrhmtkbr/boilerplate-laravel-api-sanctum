<?php

declare(strict_types=1);

namespace App\Domain\Project\ProjectTask\Services;

use App\Domain\Project\ProjectTask\Entities\ProjectTask;
use App\Domain\Project\ProjectTask\Repositories\ProjectTaskRepositoryInterface;

/**
 * Aturan bisnis Project Task yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class ProjectTaskDomainService
{
    public function __construct(
        protected readonly ProjectTaskRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(ProjectTask $entity): void {}

    public function ensureCanUpdate(ProjectTask $entity): void {}

    public function ensureCanDelete(ProjectTask $entity): void {}
}
