<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Letter extends Model
{
    protected $fillable = ['type', 'number', 'date', 'subject', 'party', 'category', 'file'];

    protected function casts(): array
    {
        return ['date' => 'date'];
    }
}
