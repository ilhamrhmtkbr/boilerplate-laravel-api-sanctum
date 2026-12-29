<?php

declare(strict_types=1);

namespace App\Infrastructure\CRM\Lead\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel leads. Tambahkan cast dan relasi di sini. */
class LeadModel extends Model
{
    use SoftDeletes;

    protected $table = 'leads';

    /** @var list<string> */
    protected $fillable = ['name'];
}
