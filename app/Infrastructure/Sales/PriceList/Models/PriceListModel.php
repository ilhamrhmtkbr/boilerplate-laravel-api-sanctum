<?php

declare(strict_types=1);

namespace App\Infrastructure\Sales\PriceList\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel price_lists. Tambahkan cast dan relasi di sini. */
class PriceListModel extends Model
{
    use SoftDeletes;

    protected $table = 'price_lists';

    /** @var list<string> */
    protected $fillable = ['name'];
}
