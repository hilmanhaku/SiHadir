<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'type', 'name', 'email', 'nis', 'password_hash', 'note', 'status',
    ];

    protected $hidden = [
        'password_hash',
    ];
}
