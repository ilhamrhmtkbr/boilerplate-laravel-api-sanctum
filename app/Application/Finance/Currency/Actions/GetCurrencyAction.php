<?php

declare(strict_types=1);

namespace App\Application\Finance\Currency\Actions;

use App\Domain\Finance\Currency\Entities\Currency;
use App\Domain\Finance\Currency\Repositories\CurrencyRepositoryInterface;

class GetCurrencyAction
{
    public function __construct(
        private readonly CurrencyRepositoryInterface $repository,
    ) {}

    public function handle(int $id): Currency
    {
        return $this->repository->findOrFail($id);
    }
}
