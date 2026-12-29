<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\TaxRate\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel tax_rates. Tambahkan cast dan relasi di sini. */
class TaxRateModel extends Model
{
    use SoftDeletes;

    protected $table = 'tax_rates';

    /** @var list<string> */
    protected $fillable = ['name'];
}
