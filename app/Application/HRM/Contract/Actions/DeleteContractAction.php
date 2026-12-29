<?php

declare(strict_types=1);

namespace App\Application\HRM\Contract\Actions;

use App\Domain\HRM\Contract\Repositories\ContractRepositoryInterface;
use App\Domain\HRM\Contract\Services\ContractDomainService;

class DeleteContractAction
{
    public function __construct(
        private readonly ContractRepositoryInterface $repository,
        private readonly ContractDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
