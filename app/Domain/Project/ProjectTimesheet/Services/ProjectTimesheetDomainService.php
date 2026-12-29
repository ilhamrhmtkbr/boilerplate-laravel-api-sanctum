<?php

declare(strict_types=1);

namespace App\Domain\Project\ProjectTimesheet\Services;

use App\Domain\Project\ProjectTimesheet\Entities\ProjectTimesheet;
use App\Domain\Project\ProjectTimesheet\Repositories\ProjectTimesheetRepositoryInterface;

/**
 * Aturan bisnis Project Timesheet yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class ProjectTimesheetDomainService
{
    public function __construct(
        protected readonly ProjectTimesheetRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(ProjectTimesheet $entity): void {}

    public function ensureCanUpdate(ProjectTimesheet $entity): void {}

    public function ensureCanDelete(ProjectTimesheet $entity): void {}
}
