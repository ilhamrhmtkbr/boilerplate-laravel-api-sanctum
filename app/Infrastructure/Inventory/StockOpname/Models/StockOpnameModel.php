<?php

declare(strict_types=1);

namespace App\Infrastructure\Inventory\StockOpname\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel stock_opnames. Tambahkan cast dan relasi di sini. */
class StockOpnameModel extends Model
{
    use SoftDeletes;

    protected $table = 'stock_opnames';

    /** @var list<string> */
    protected $fillable = ['name'];
}
