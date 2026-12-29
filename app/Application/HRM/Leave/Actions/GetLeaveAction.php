<?php

declare(strict_types=1);

namespace App\Application\HRM\Leave\Actions;

use App\Domain\HRM\Leave\Entities\Leave;
use App\Domain\HRM\Leave\Repositories\LeaveRepositoryInterface;

class GetLeaveAction
{
    public function __construct(
        private readonly LeaveRepositoryInterface $repository,
    ) {}

    public function handle(int $id): Leave
    {
        return $this->repository->findOrFail($id);
    }
}
