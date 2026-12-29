<?php

declare(strict_types=1);

namespace App\Domain\Finance\Invoice\Repositories;

use App\Domain\Finance\Invoice\Entities\Invoice;
use App\Domain\Finance\Invoice\Exceptions\InvoiceNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface InvoiceRepositoryInterface
{
    public function findById(int $id): ?Invoice;

    /** @throws InvoiceNotFoundException */
    public function findOrFail(int $id): Invoice;

    public function save(Invoice $entity): Invoice;

    public function delete(Invoice $entity): void;
}
