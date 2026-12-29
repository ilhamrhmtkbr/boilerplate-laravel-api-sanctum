<?php

declare(strict_types=1);

namespace App\Application\Finance\BankAccount\Actions;

use App\Application\Finance\BankAccount\DTOs\BankAccountData;
use App\Domain\Finance\BankAccount\Entities\BankAccount;
use App\Domain\Finance\BankAccount\Repositories\BankAccountRepositoryInterface;
use App\Domain\Finance\BankAccount\Services\BankAccountDomainService;

class UpdateBankAccountAction
{
    public function __construct(
        private readonly BankAccountRepositoryInterface $repository,
        private readonly BankAccountDomainService $service,
    ) {}

    public function handle(int $id, BankAccountData $data): BankAccount
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
