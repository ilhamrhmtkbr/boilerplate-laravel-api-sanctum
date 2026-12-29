<?php

declare(strict_types=1);

namespace App\Infrastructure\Inventory\Product\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel products. Tambahkan cast dan relasi di sini. */
class ProductModel extends Model
{
    use SoftDeletes;

    protected $table = 'products';

    /** @var list<string> */
    protected $fillable = ['name'];
}
