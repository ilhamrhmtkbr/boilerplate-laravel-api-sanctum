<?php

declare(strict_types=1);

namespace App\Infrastructure\Asset\AssetDisposal\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel asset_disposals. Tambahkan cast dan relasi di sini. */
class AssetDisposalModel extends Model
{
    use SoftDeletes;

    protected $table = 'asset_disposals';

    /** @var list<string> */
    protected $fillable = ['name'];
}
