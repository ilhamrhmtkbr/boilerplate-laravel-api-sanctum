<?php

declare(strict_types=1);

namespace App\Infrastructure\Asset\AssetDepreciation\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\WithTitle;

/** Kolom file Excel Asset Depreciation. Cast angka ke int/float di map() agar bisa dihitung. */
class AssetDepreciationExport extends \App\Infrastructure\Shared\Exports\SafeExport implements WithTitle
{
    public function __construct(private readonly Builder $query) {}

    public function query(): Builder
    {
        return $this->query;
    }

    public function title(): string
    {
        return mb_substr('Asset Depreciation', 0, 31); // batas panjang nama sheet
    }

    /** @return list<string> */
    public function headings(): array
    {
        return ['ID', 'Name', 'Created At', 'Updated At'];
    }

    /** @return list<mixed> */
    public function map(mixed $row): array
    {
        return [
            $row->getKey(),
            $row->name,
            $row->created_at?->format('Y-m-d H:i:s'),
            $row->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
