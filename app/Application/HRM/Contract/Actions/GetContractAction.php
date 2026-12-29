<?php

declare(strict_types=1);

namespace App\Application\HRM\Contract\Actions;

use App\Domain\HRM\Contract\Entities\Contract;
use App\Domain\HRM\Contract\Repositories\ContractRepositoryInterface;

class GetContractAction
{
    public function __construct(
        private readonly ContractRepositoryInterface $repository,
    ) {}

    public function handle(int $id): Contract
    {
        return $this->repository->findOrFail($id);
    }
}
