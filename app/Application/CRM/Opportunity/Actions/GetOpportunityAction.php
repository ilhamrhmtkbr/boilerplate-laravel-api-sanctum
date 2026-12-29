<?php

declare(strict_types=1);

namespace App\Application\CRM\Opportunity\Actions;

use App\Domain\CRM\Opportunity\Entities\Opportunity;
use App\Domain\CRM\Opportunity\Repositories\OpportunityRepositoryInterface;

class GetOpportunityAction
{
    public function __construct(
        private readonly OpportunityRepositoryInterface $repository,
    ) {}

    public function handle(int $id): Opportunity
    {
        return $this->repository->findOrFail($id);
    }
}
