<?php

declare(strict_types=1);

namespace App\Infrastructure\CRM\Activity\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel activities. Tambahkan cast dan relasi di sini. */
class ActivityModel extends Model
{
    use SoftDeletes;

    protected $table = 'activities';

    /** @var list<string> */
    protected $fillable = ['name'];
}
