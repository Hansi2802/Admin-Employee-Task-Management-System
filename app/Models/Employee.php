<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

final class Employee extends Model
{
    protected $table = 'employees';

    protected $fillable = [
        'name',
        'password',
        'email',
        'phone',
        'department',
    ];

    protected $hidden = [
        'password',
    ];

    public function tasks()
    {
        return $this->hasMany(Task::class, 'employee_id');
    }
}