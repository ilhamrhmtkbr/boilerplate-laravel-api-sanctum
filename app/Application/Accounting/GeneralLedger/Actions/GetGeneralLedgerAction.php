<?php

declare(strict_types=1);

namespace App\Application\Accounting\GeneralLedger\Actions;

use App\Domain\Accounting\GeneralLedger\Entities\GeneralLedger;
use App\Domain\Accounting\GeneralLedger\Repositories\GeneralLedgerRepositoryInterface;

class GetGeneralLedgerAction
{
    public function __construct(
        private readonly GeneralLedgerRepositoryInterface $repository,
    ) {}

    public function handle(int $id): GeneralLedger
    {
        return $this->repository->findOrFail($id);
    }
}
