<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\JournalEntry\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel journal_entries. Tambahkan cast dan relasi di sini. */
class JournalEntryModel extends Model
{
    use SoftDeletes;

    protected $table = 'journal_entries';

    /** @var list<string> */
    protected $fillable = ['name'];
}
