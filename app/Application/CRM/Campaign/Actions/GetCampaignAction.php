<?php

declare(strict_types=1);

namespace App\Application\CRM\Campaign\Actions;

use App\Domain\CRM\Campaign\Entities\Campaign;
use App\Domain\CRM\Campaign\Repositories\CampaignRepositoryInterface;

class GetCampaignAction
{
    public function __construct(
        private readonly CampaignRepositoryInterface $repository,
    ) {}

    public function handle(int $id): Campaign
    {
        return $this->repository->findOrFail($id);
    }
}
