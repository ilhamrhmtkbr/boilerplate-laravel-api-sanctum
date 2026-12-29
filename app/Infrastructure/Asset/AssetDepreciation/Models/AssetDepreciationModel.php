<?php

declare(strict_types=1);

namespace App\Infrastructure\Asset\AssetDepreciation\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel asset_depreciations. Tambahkan cast dan relasi di sini. */
class AssetDepreciationModel extends Model
{
    use SoftDeletes;

    protected $table = 'asset_depreciations';

    /** @var list<string> */
    protected $fillable = ['name'];
}
