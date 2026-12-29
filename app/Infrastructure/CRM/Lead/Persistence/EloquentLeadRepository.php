<?php

declare(strict_types=1);

namespace App\Infrastructure\CRM\Lead\Persistence;

use App\Domain\CRM\Lead\Entities\Lead;
use App\Domain\CRM\Lead\Exceptions\LeadNotFoundException;
use App\Domain\CRM\Lead\Repositories\LeadRepositoryInterface;
use App\Infrastructure\CRM\Lead\Models\LeadModel;

class EloquentLeadRepository implements LeadRepositoryInterface
{
    public function findById(int $id): ?Lead
    {
        $record = LeadModel::query()->find($id);

        return $record === null ? null : LeadMapper::toEntity($record);
    }

    public function findOrFail(int $id): Lead
    {
        return $this->findById($id) ?? throw LeadNotFoundException::withId($id);
    }

    public function save(Lead $entity): Lead
    {
        $record = $entity->id() === null
            ? new LeadModel
            : LeadModel::query()->find($entity->id())
                ?? throw LeadNotFoundException::withId($entity->id());

        $record->fill(LeadMapper::toAttributes($entity))->save();

        return LeadMapper::toEntity($record->refresh());
    }

    public function delete(Lead $entity): void
    {
        if ($entity->id() !== null) {
            LeadModel::query()->find($entity->id())?->delete();
        }
    }
}
