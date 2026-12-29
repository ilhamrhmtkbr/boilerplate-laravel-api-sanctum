<?php

declare(strict_types=1);

namespace App\Infrastructure\Sales\Quotation\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel quotations. Tambahkan cast dan relasi di sini. */
class QuotationModel extends Model
{
    use SoftDeletes;

    protected $table = 'quotations';

    /** @var list<string> */
    protected $fillable = ['name'];
}
