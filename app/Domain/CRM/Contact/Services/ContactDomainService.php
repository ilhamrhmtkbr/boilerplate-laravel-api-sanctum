<?php

declare(strict_types=1);

namespace App\Domain\CRM\Contact\Services;

use App\Domain\CRM\Contact\Entities\Contact;
use App\Domain\CRM\Contact\Repositories\ContactRepositoryInterface;

/**
 * Aturan bisnis Contact yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class ContactDomainService
{
    public function __construct(
        protected readonly ContactRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(Contact $entity): void {}

    public function ensureCanUpdate(Contact $entity): void {}

    public function ensureCanDelete(Contact $entity): void {}
}
