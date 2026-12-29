<?php

declare(strict_types=1);

namespace App\Domain\HRM\Attendance\Services;

use App\Domain\HRM\Attendance\Entities\Attendance;
use App\Domain\HRM\Attendance\Repositories\AttendanceRepositoryInterface;

/**
 * Aturan bisnis Attendance yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class AttendanceDomainService
{
    public function __construct(
        protected readonly AttendanceRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(Attendance $entity): void {}

    public function ensureCanUpdate(Attendance $entity): void {}

    public function ensureCanDelete(Attendance $entity): void {}
}
