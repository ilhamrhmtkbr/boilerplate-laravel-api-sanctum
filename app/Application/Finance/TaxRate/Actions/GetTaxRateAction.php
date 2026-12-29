<?php

declare(strict_types=1);

namespace App\Application\Finance\TaxRate\Actions;

use App\Domain\Finance\TaxRate\Entities\TaxRate;
use App\Domain\Finance\TaxRate\Repositories\TaxRateRepositoryInterface;

class GetTaxRateAction
{
    public function __construct(
        private readonly TaxRateRepositoryInterface $repository,
    ) {}

    public function handle(int $id): TaxRate
    {
        return $this->repository->findOrFail($id);
    }
}
