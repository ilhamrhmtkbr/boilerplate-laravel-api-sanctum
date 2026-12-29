<?php

declare(strict_types=1);

namespace App\Application\Finance\Invoice\Actions;

use App\Application\Finance\Invoice\DTOs\InvoiceData;
use App\Domain\Finance\Invoice\Entities\Invoice;
use App\Domain\Finance\Invoice\Repositories\InvoiceRepositoryInterface;
use App\Domain\Finance\Invoice\Services\InvoiceDomainService;

class UpdateInvoiceAction
{
    public function __construct(
        private readonly InvoiceRepositoryInterface $repository,
        private readonly InvoiceDomainService $service,
    ) {}

    public function handle(int $id, InvoiceData $data): Invoice
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
