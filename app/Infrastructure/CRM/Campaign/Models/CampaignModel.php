<?php

declare(strict_types=1);

namespace App\Infrastructure\CRM\Campaign\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel campaigns. Tambahkan cast dan relasi di sini. */
class CampaignModel extends Model
{
    use SoftDeletes;

    protected $table = 'campaigns';

    /** @var list<string> */
    protected $fillable = ['name'];
}
