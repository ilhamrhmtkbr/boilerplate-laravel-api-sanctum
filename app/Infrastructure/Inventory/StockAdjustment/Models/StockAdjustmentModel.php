<?php

declare(strict_types=1);

namespace App\Infrastructure\Inventory\StockAdjustment\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel stock_adjustments. Tambahkan cast dan relasi di sini. */
class StockAdjustmentModel extends Model
{
    use SoftDeletes;

    protected $table = 'stock_adjustments';

    /** @var list<string> */
    protected $fillable = ['name'];
}
