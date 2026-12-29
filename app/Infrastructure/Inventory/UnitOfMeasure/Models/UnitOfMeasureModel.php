<?php

declare(strict_types=1);

namespace App\Infrastructure\Inventory\UnitOfMeasure\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel unit_of_measures. Tambahkan cast dan relasi di sini. */
class UnitOfMeasureModel extends Model
{
    use SoftDeletes;

    protected $table = 'unit_of_measures';

    /** @var list<string> */
    protected $fillable = ['name'];
}
