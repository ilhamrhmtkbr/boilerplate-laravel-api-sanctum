<?php

declare(strict_types=1);

namespace App\Domain\HRM\Position\Services;

use App\Domain\HRM\Position\Entities\Position;
use App\Domain\HRM\Position\Repositories\PositionRepositoryInterface;

/**
 * Aturan bisnis Position yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class PositionDomainService
{
    public function __construct(
        protected readonly PositionRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(Position $entity): void {}

    public function ensureCanUpdate(Position $entity): void {}

    public function ensureCanDelete(Position $entity): void {}
}
