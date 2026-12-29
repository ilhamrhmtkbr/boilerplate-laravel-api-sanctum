<?php

declare(strict_types=1);

namespace App\Infrastructure\Accounting\ClosingEntry\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel closing_entries. Tambahkan cast dan relasi di sini. */
class ClosingEntryModel extends Model
{
    use SoftDeletes;

    protected $table = 'closing_entries';

    /** @var list<string> */
    protected $fillable = ['name'];
}
