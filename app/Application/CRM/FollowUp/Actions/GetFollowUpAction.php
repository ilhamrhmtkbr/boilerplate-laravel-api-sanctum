<?php

declare(strict_types=1);

namespace App\Application\CRM\FollowUp\Actions;

use App\Domain\CRM\FollowUp\Entities\FollowUp;
use App\Domain\CRM\FollowUp\Repositories\FollowUpRepositoryInterface;

class GetFollowUpAction
{
    public function __construct(
        private readonly FollowUpRepositoryInterface $repository,
    ) {}

    public function handle(int $id): FollowUp
    {
        return $this->repository->findOrFail($id);
    }
}
