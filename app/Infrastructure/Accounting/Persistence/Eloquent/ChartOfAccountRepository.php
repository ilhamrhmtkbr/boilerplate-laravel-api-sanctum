<?php

declare(strict_types=1);

namespace App\Infrastructure\Accounting\Persistence\Eloquent;

use App\Domain\Accounting\Entities\ChartOfAccount as ChartOfAccountEntity;
use App\Domain\Accounting\Repositories\Contracts\ChartOfAccountRepositoryInterface;
use App\Infrastructure\Accounting\Eloquent\ChartOfAccount as ChartOfAccountModel;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ChartOfAccountRepository implements ChartOfAccountRepositoryInterface
{
    public function __construct(
        private readonly ChartOfAccountModel $model,
    ) {}

    public function findById(int $id): ?ChartOfAccountEntity
    {
        $record = $this->model->find($id);
        return $record ? $this->toEntity($record) : null;
    }

    public function findOrFail(int $id): ChartOfAccountEntity
    {
        try {
            $record = $this->model->findOrFail($id);
        } catch (ModelNotFoundException $e) {
            throw new \DomainException("ChartOfAccount with ID {$id} not found.", 404, $e);
        }
        return $this->toEntity($record);
    }

    public function create(array $data): ChartOfAccountEntity
    {
        $record = $this->model->create($data);
        return $this->toEntity($record);
    }

    public function update(int $id, array $data): ChartOfAccountEntity
    {
        $record = $this->model->newQuery()->findOrFail($id);
        $record->update($data);
        return $this->toEntity($record->fresh());
    }

    public function delete(int $id): bool
    {
        return (bool) $this->model->newQuery()->findOrFail($id)->delete();
    }

    public function exists(int $id): bool
    {
        return $this->model->where('id', $id)->exists();
    }

    private function toEntity(ChartOfAccountModel $model): ChartOfAccountEntity
    {
        return ChartOfAccountEntity::reconstitute($model->toArray());
    }
}
