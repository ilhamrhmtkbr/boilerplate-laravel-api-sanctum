<?php

declare(strict_types=1);

namespace App\Infrastructure\CRM\Contact\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel contacts. Tambahkan cast dan relasi di sini. */
class ContactModel extends Model
{
    use SoftDeletes;

    protected $table = 'contacts';

    /** @var list<string> */
    protected $fillable = ['name'];
}
