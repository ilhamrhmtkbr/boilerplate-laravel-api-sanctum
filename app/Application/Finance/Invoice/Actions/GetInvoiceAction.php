<?php

declare(strict_types=1);

namespace App\Application\Finance\Invoice\Actions;

use App\Domain\Finance\Invoice\Entities\Invoice;
use App\Domain\Finance\Invoice\Repositories\InvoiceRepositoryInterface;

class GetInvoiceAction
{
    public function __construct(
        private readonly InvoiceRepositoryInterface $repository,
    ) {}

    public function handle(int $id): Invoice
    {
        return $this->repository->findOrFail($id);
    }
}
