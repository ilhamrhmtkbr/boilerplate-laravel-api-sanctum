<?php

declare(strict_types=1);

namespace App\Application\HRM\Position\Actions;

use App\Application\HRM\Position\DTOs\PositionData;
use App\Domain\HRM\Position\Entities\Position;
use App\Domain\HRM\Position\Repositories\PositionRepositoryInterface;
use App\Domain\HRM\Position\Services\PositionDomainService;

class UpdatePositionAction
{
    public function __construct(
        private readonly PositionRepositoryInterface $repository,
        private readonly PositionDomainService $service,
    ) {}

    public function handle(int $id, PositionData $data): Position
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
