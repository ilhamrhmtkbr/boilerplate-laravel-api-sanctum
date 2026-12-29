<?php

declare(strict_types=1);

namespace App\Domain\CRM\Contact\Repositories;

use App\Domain\CRM\Contact\Entities\Contact;
use App\Domain\CRM\Contact\Exceptions\ContactNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface ContactRepositoryInterface
{
    public function findById(int $id): ?Contact;

    /** @throws ContactNotFoundException */
    public function findOrFail(int $id): Contact;

    public function save(Contact $entity): Contact;

    public function delete(Contact $entity): void;
}
