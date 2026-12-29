<?php

declare(strict_types=1);

namespace App\Application\HRM\Contract\Actions;

use App\Application\HRM\Contract\DTOs\ContractData;
use App\Domain\HRM\Contract\Entities\Contract;
use App\Domain\HRM\Contract\Repositories\ContractRepositoryInterface;
use App\Domain\HRM\Contract\Services\ContractDomainService;

class UpdateContractAction
{
    public function __construct(
        private readonly ContractRepositoryInterface $repository,
        private readonly ContractDomainService $service,
    ) {}

    public function handle(int $id, ContractData $data): Contract
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
