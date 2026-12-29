<?php

declare(strict_types=1);

namespace App\Application\Finance\Account\Actions;

use App\Application\Finance\Account\DTOs\AccountData;
use App\Domain\Finance\Account\Entities\Account;
use App\Domain\Finance\Account\Repositories\AccountRepositoryInterface;
use App\Domain\Finance\Account\Services\AccountDomainService;

class UpdateAccountAction
{
    public function __construct(
        private readonly AccountRepositoryInterface $repository,
        private readonly AccountDomainService $service,
    ) {}

    public function handle(int $id, AccountData $data): Account
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
