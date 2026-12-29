<?php

declare(strict_types=1);

namespace App\Infrastructure\Accounting\GeneralLedger\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel general_ledgers. Tambahkan cast dan relasi di sini. */
class GeneralLedgerModel extends Model
{
    use SoftDeletes;

    protected $table = 'general_ledgers';

    /** @var list<string> */
    protected $fillable = ['name'];
}
