<?php

declare(strict_types=1);

namespace App\Infrastructure\Procurement\PurchaseOrderItem\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel purchase_order_items. Tambahkan cast dan relasi di sini. */
class PurchaseOrderItemModel extends Model
{
    use SoftDeletes;

    protected $table = 'purchase_order_items';

    /** @var list<string> */
    protected $fillable = ['name'];
}
