<?php

declare(strict_types=1);

namespace App\Infrastructure\CRM\Opportunity\Persistence;

use App\Domain\CRM\Opportunity\Entities\Opportunity;
use App\Domain\CRM\Opportunity\Exceptions\OpportunityNotFoundException;
use App\Domain\CRM\Opportunity\Repositories\OpportunityRepositoryInterface;
use App\Infrastructure\CRM\Opportunity\Models\OpportunityModel;

class EloquentOpportunityRepository implements OpportunityRepositoryInterface
{
    public function findById(int $id): ?Opportunity
    {
        $record = OpportunityModel::query()->find($id);

        return $record === null ? null : OpportunityMapper::toEntity($record);
    }

    public function findOrFail(int $id): Opportunity
    {
        return $this->findById($id) ?? throw OpportunityNotFoundException::withId($id);
    }

    public function save(Opportunity $entity): Opportunity
    {
        $record = $entity->id() === null
            ? new OpportunityModel
            : OpportunityModel::query()->find($entity->id())
                ?? throw OpportunityNotFoundException::withId($entity->id());

        $record->fill(OpportunityMapper::toAttributes($entity))->save();

        return OpportunityMapper::toEntity($record->refresh());
    }

    public function delete(Opportunity $entity): void
    {
        if ($entity->id() !== null) {
            OpportunityModel::query()->find($entity->id())?->delete();
        }
    }
}
