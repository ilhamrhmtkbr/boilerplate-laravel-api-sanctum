<?php

declare(strict_types=1);

namespace App\Infrastructure\CRM\FollowUp\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel follow_ups. Tambahkan cast dan relasi di sini. */
class FollowUpModel extends Model
{
    use SoftDeletes;

    protected $table = 'follow_ups';

    /** @var list<string> */
    protected $fillable = ['name'];
}
