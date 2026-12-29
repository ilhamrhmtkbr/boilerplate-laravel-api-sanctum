<?php

declare(strict_types=1);

namespace App\Domain\HRM\Training\Services;

use App\Domain\HRM\Training\Entities\Training;
use App\Domain\HRM\Training\Repositories\TrainingRepositoryInterface;

/**
 * Aturan bisnis Training yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class TrainingDomainService
{
    public function __construct(
        protected readonly TrainingRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(Training $entity): void {}

    public function ensureCanUpdate(Training $entity): void {}

    public function ensureCanDelete(Training $entity): void {}
}
