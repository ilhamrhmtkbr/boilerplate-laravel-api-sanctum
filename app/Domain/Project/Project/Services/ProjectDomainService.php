<?php

declare(strict_types=1);

namespace App\Domain\Project\Project\Services;

use App\Domain\Project\Project\Entities\Project;
use App\Domain\Project\Project\Repositories\ProjectRepositoryInterface;

/**
 * Aturan bisnis Project yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class ProjectDomainService
{
    public function __construct(
        protected readonly ProjectRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(Project $entity): void {}

    public function ensureCanUpdate(Project $entity): void {}

    public function ensureCanDelete(Project $entity): void {}
}
