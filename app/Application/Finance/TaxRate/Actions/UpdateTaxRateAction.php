<?php

declare(strict_types=1);

namespace App\Application\Finance\TaxRate\Actions;

use App\Application\Finance\TaxRate\DTOs\TaxRateData;
use App\Domain\Finance\TaxRate\Entities\TaxRate;
use App\Domain\Finance\TaxRate\Repositories\TaxRateRepositoryInterface;
use App\Domain\Finance\TaxRate\Services\TaxRateDomainService;

class UpdateTaxRateAction
{
    public function __construct(
        private readonly TaxRateRepositoryInterface $repository,
        private readonly TaxRateDomainService $service,
    ) {}

    public function handle(int $id, TaxRateData $data): TaxRate
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
