<?php

declare(strict_types=1);

namespace App\Application\Finance\FiscalYear\Actions;

use App\Domain\Finance\FiscalYear\Entities\FiscalYear;
use App\Domain\Finance\FiscalYear\Repositories\FiscalYearRepositoryInterface;

class GetFiscalYearAction
{
    public function __construct(
        private readonly FiscalYearRepositoryInterface $repository,
    ) {}

    public function handle(int $id): FiscalYear
    {
        return $this->repository->findOrFail($id);
    }
}
