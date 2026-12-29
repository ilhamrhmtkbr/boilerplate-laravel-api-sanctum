<?php

declare(strict_types=1);

namespace App\Application\Sales\Quotation\Actions;

use App\Application\Sales\Quotation\DTOs\QuotationData;
use App\Domain\Sales\Quotation\Entities\Quotation;
use App\Domain\Sales\Quotation\Repositories\QuotationRepositoryInterface;
use App\Domain\Sales\Quotation\Services\QuotationDomainService;

class UpdateQuotationAction
{
    public function __construct(
        private readonly QuotationRepositoryInterface $repository,
        private readonly QuotationDomainService $service,
    ) {}

    public function handle(int $id, QuotationData $data): Quotation
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
