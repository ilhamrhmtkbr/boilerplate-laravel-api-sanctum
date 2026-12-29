<?php

declare(strict_types=1);

namespace App\Infrastructure\Inventory\StockMovement\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel stock_movements. Tambahkan cast dan relasi di sini. */
class StockMovementModel extends Model
{
    use SoftDeletes;

    protected $table = 'stock_movements';

    /** @var list<string> */
    protected $fillable = ['name'];
}
