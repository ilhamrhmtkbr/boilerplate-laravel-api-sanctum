<?php

declare(strict_types=1);

namespace App\Domain\Project\ProjectMember\Services;

use App\Domain\Project\ProjectMember\Entities\ProjectMember;
use App\Domain\Project\ProjectMember\Repositories\ProjectMemberRepositoryInterface;

/**
 * Aturan bisnis Project Member yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class ProjectMemberDomainService
{
    public function __construct(
        protected readonly ProjectMemberRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(ProjectMember $entity): void {}

    public function ensureCanUpdate(ProjectMember $entity): void {}

    public function ensureCanDelete(ProjectMember $entity): void {}
}
