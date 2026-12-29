<?php

declare(strict_types=1);

namespace App\Infrastructure\CRM\Campaign\Persistence;

use App\Domain\CRM\Campaign\Entities\Campaign;
use App\Domain\CRM\Campaign\Exceptions\CampaignNotFoundException;
use App\Domain\CRM\Campaign\Repositories\CampaignRepositoryInterface;
use App\Infrastructure\CRM\Campaign\Models\CampaignModel;

class EloquentCampaignRepository implements CampaignRepositoryInterface
{
    public function findById(int $id): ?Campaign
    {
        $record = CampaignModel::query()->find($id);

        return $record === null ? null : CampaignMapper::toEntity($record);
    }

    public function findOrFail(int $id): Campaign
    {
        return $this->findById($id) ?? throw CampaignNotFoundException::withId($id);
    }

    public function save(Campaign $entity): Campaign
    {
        $record = $entity->id() === null
            ? new CampaignModel
            : CampaignModel::query()->find($entity->id())
                ?? throw CampaignNotFoundException::withId($entity->id());

        $record->fill(CampaignMapper::toAttributes($entity))->save();

        return CampaignMapper::toEntity($record->refresh());
    }

    public function delete(Campaign $entity): void
    {
        if ($entity->id() !== null) {
            CampaignModel::query()->find($entity->id())?->delete();
        }
    }
}
