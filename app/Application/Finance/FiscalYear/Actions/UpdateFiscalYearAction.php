<?php

declare(strict_types=1);

namespace App\Application\Finance\FiscalYear\Actions;

use App\Application\Finance\FiscalYear\DTOs\FiscalYearData;
use App\Domain\Finance\FiscalYear\Entities\FiscalYear;
use App\Domain\Finance\FiscalYear\Repositories\FiscalYearRepositoryInterface;
use App\Domain\Finance\FiscalYear\Services\FiscalYearDomainService;

class UpdateFiscalYearAction
{
    public function __construct(
        private readonly FiscalYearRepositoryInterface $repository,
        private readonly FiscalYearDomainService $service,
    ) {}

    public function handle(int $id, FiscalYearData $data): FiscalYear
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
