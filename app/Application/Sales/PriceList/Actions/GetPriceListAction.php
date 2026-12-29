<?php

declare(strict_types=1);

namespace App\Application\Sales\PriceList\Actions;

use App\Domain\Sales\PriceList\Entities\PriceList;
use App\Domain\Sales\PriceList\Repositories\PriceListRepositoryInterface;

class GetPriceListAction
{
    public function __construct(
        private readonly PriceListRepositoryInterface $repository,
    ) {}

    public function handle(int $id): PriceList
    {
        return $this->repository->findOrFail($id);
    }
}
