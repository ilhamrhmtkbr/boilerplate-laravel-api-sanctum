<?php

declare(strict_types=1);

namespace App\Infrastructure\Asset\AssetTransfer\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel asset_transfers. Tambahkan cast dan relasi di sini. */
class AssetTransferModel extends Model
{
    use SoftDeletes;

    protected $table = 'asset_transfers';

    /** @var list<string> */
    protected $fillable = ['name'];
}
