<?php

declare(strict_types=1);

namespace App\Infrastructure\Inventory\ProductCategory\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel product_categories. Tambahkan cast dan relasi di sini. */
class ProductCategoryModel extends Model
{
    use SoftDeletes;

    protected $table = 'product_categories';

    /** @var list<string> */
    protected $fillable = ['name'];
}
