<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

final class Admin extends Model
{
    protected $table = 'admins';

    protected $fillable = [
        'name',
        'username',
        'password',
    ];

    protected $hidden = [
        'password',
    ];
}