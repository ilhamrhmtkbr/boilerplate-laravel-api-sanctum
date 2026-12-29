<?php

declare(strict_types=1);

namespace App\Infrastructure\CRM\Opportunity\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel opportunities. Tambahkan cast dan relasi di sini. */
class OpportunityModel extends Model
{
    use SoftDeletes;

    protected $table = 'opportunities';

    /** @var list<string> */
    protected $fillable = ['name'];
}
