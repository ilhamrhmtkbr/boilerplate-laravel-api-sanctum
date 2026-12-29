<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Recruitment\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel recruitments. Tambahkan cast dan relasi di sini. */
class RecruitmentModel extends Model
{
    use SoftDeletes;

    protected $table = 'recruitments';

    /** @var list<string> */
    protected $fillable = ['name'];
}
