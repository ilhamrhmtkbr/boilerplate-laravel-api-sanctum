<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Attendance\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel attendances. Tambahkan cast dan relasi di sini. */
class AttendanceModel extends Model
{
    use SoftDeletes;

    protected $table = 'attendances';

    /** @var list<string> */
    protected $fillable = ['name'];
}
