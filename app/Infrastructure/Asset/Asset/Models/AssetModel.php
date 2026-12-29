<?php

declare(strict_types=1);

namespace App\Infrastructure\Asset\Asset\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel assets. Tambahkan cast dan relasi di sini. */
class AssetModel extends Model
{
    use SoftDeletes;

    protected $table = 'assets';

    /** @var list<string> */
    protected $fillable = ['name'];
}
