<?php

declare(strict_types=1);

namespace App\Infrastructure\Asset\AssetCategory\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel asset_categories. Tambahkan cast dan relasi di sini. */
class AssetCategoryModel extends Model
{
    use SoftDeletes;

    protected $table = 'asset_categories';

    /** @var list<string> */
    protected $fillable = ['name'];
}
