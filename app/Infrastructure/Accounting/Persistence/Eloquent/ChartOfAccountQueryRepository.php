<?php

declare(strict_types=1);

namespace App\Infrastructure\Accounting\Persistence\Eloquent;

use App\Application\Accounting\ChartOfAccount\Contracts\ChartOfAccountQueryRepositoryInterface;
use App\Infrastructure\Accounting\Eloquent\ChartOfAccount as ChartOfAccountModel;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;

class ChartOfAccountQueryRepository implements ChartOfAccountQueryRepositoryInterface
{
    public function __construct(
        private readonly ChartOfAccountModel $model,
    ) {}

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->newQuery();

        if (!empty($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        if (!empty($filters['sort']) && !empty($filters['order'])) {
            $allowedSorts = ['id', 'name', 'created_at'];
            $sort  = in_array($filters['sort'], $allowedSorts, true) ? $filters['sort'] : 'created_at';
            $order = strtolower($filters['order']) === 'asc' ? 'asc' : 'desc';
            $query->orderBy($sort, $order);
        } else {
            $query->latest();
        }

        /** @var LengthAwarePaginator $paginator */
        $paginator = $query->paginate(
            perPage:  $perPage,
            columns:  ['*'],
            pageName: 'page',
            page:     $filters['page'] ?? null,
        );

        $paginator->getCollection()->transform(fn ($record) => $record->toArray());

        return $paginator;
    }

    public function findOrFail(int $id): array
    {
        try {
            $record = $this->model->newQuery()->findOrFail($id);
        } catch (ModelNotFoundException $e) {
            throw new \DomainException("ChartOfAccount with ID {$id} not found.", 404, $e);
        }

        return $record->toArray();
    }
}
