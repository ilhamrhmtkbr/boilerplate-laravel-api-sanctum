<?php

declare(strict_types=1);

namespace App\Infrastructure\Procurement\GoodsReceipt\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel goods_receipts. Tambahkan cast dan relasi di sini. */
class GoodsReceiptModel extends Model
{
    use SoftDeletes;

    protected $table = 'goods_receipts';

    /** @var list<string> */
    protected $fillable = ['name'];
}
