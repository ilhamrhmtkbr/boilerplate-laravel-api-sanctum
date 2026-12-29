<?php

declare(strict_types=1);

namespace App\Infrastructure\Procurement\PurchaseOrder\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel purchase_orders. Tambahkan cast dan relasi di sini. */
class PurchaseOrderModel extends Model
{
    use SoftDeletes;

    protected $table = 'purchase_orders';

    /** @var list<string> */
    protected $fillable = ['name'];
}
