<?php

declare(strict_types=1);

namespace App\Application\CRM\Lead\Actions;

use App\Domain\CRM\Lead\Entities\Lead;
use App\Domain\CRM\Lead\Repositories\LeadRepositoryInterface;

class GetLeadAction
{
    public function __construct(
        private readonly LeadRepositoryInterface $repository,
    ) {}

    public function handle(int $id): Lead
    {
        return $this->repository->findOrFail($id);
    }
}
