<?php

declare(strict_types=1);

namespace App\Application\HRM\Position\Actions;

use App\Domain\HRM\Position\Entities\Position;
use App\Domain\HRM\Position\Repositories\PositionRepositoryInterface;

class GetPositionAction
{
    public function __construct(
        private readonly PositionRepositoryInterface $repository,
    ) {}

    public function handle(int $id): Position
    {
        return $this->repository->findOrFail($id);
    }
}
