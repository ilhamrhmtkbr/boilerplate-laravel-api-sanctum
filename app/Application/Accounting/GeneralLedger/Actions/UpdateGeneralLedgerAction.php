<?php

declare(strict_types=1);

namespace App\Application\Accounting\GeneralLedger\Actions;

use App\Application\Accounting\GeneralLedger\DTOs\GeneralLedgerData;
use App\Domain\Accounting\GeneralLedger\Entities\GeneralLedger;
use App\Domain\Accounting\GeneralLedger\Repositories\GeneralLedgerRepositoryInterface;
use App\Domain\Accounting\GeneralLedger\Services\GeneralLedgerDomainService;

class UpdateGeneralLedgerAction
{
    public function __construct(
        private readonly GeneralLedgerRepositoryInterface $repository,
        private readonly GeneralLedgerDomainService $service,
    ) {}

    public function handle(int $id, GeneralLedgerData $data): GeneralLedger
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
