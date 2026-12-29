<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Payslip\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel payslips. Tambahkan cast dan relasi di sini. */
class PayslipModel extends Model
{
    use SoftDeletes;

    protected $table = 'payslips';

    /** @var list<string> */
    protected $fillable = ['name'];
}
