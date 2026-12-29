<?php

declare(strict_types=1);

namespace App\Infrastructure\Asset\AssetMaintenance\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel asset_maintenances. Tambahkan cast dan relasi di sini. */
class AssetMaintenanceModel extends Model
{
    use SoftDeletes;

    protected $table = 'asset_maintenances';

    /** @var list<string> */
    protected $fillable = ['name'];
}
