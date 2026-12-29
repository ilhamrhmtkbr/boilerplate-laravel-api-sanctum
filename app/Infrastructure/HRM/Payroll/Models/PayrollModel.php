<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Payroll\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel payrolls. Tambahkan cast dan relasi di sini. */
class PayrollModel extends Model
{
    use SoftDeletes;

    protected $table = 'payrolls';

    /** @var list<string> */
    protected $fillable = ['name'];
}
