<?php

declare(strict_types=1);

namespace App\Infrastructure\Inventory\Warehouse\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel warehouses. Tambahkan cast dan relasi di sini. */
class WarehouseModel extends Model
{
    use SoftDeletes;

    protected $table = 'warehouses';

    /** @var list<string> */
    protected $fillable = ['name'];
}
