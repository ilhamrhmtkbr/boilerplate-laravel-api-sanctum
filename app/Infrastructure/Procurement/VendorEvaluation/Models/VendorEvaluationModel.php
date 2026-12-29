<?php

declare(strict_types=1);

namespace App\Infrastructure\Procurement\VendorEvaluation\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel vendor_evaluations. Tambahkan cast dan relasi di sini. */
class VendorEvaluationModel extends Model
{
    use SoftDeletes;

    protected $table = 'vendor_evaluations';

    /** @var list<string> */
    protected $fillable = ['name'];
}
