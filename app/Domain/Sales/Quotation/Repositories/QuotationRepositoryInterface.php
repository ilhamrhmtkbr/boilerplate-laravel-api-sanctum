<?php

declare(strict_types=1);

namespace App\Domain\Sales\Quotation\Repositories;

use App\Domain\Sales\Quotation\Entities\Quotation;
use App\Domain\Sales\Quotation\Exceptions\QuotationNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface QuotationRepositoryInterface
{
    public function findById(int $id): ?Quotation;

    /** @throws QuotationNotFoundException */
    public function findOrFail(int $id): Quotation;

    public function save(Quotation $entity): Quotation;

    public function delete(Quotation $entity): void;
}
