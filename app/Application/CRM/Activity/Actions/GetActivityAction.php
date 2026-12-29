<?php

declare(strict_types=1);

namespace App\Application\CRM\Activity\Actions;

use App\Domain\CRM\Activity\Entities\Activity;
use App\Domain\CRM\Activity\Repositories\ActivityRepositoryInterface;

class GetActivityAction
{
    public function __construct(
        private readonly ActivityRepositoryInterface $repository,
    ) {}

    public function handle(int $id): Activity
    {
        return $this->repository->findOrFail($id);
    }
}
