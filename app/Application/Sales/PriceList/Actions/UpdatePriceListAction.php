<?php

declare(strict_types=1);

namespace App\Application\Sales\PriceList\Actions;

use App\Application\Sales\PriceList\DTOs\PriceListData;
use App\Domain\Sales\PriceList\Entities\PriceList;
use App\Domain\Sales\PriceList\Repositories\PriceListRepositoryInterface;
use App\Domain\Sales\PriceList\Services\PriceListDomainService;

class UpdatePriceListAction
{
    public function __construct(
        private readonly PriceListRepositoryInterface $repository,
        private readonly PriceListDomainService $service,
    ) {}

    public function handle(int $id, PriceListData $data): PriceList
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
