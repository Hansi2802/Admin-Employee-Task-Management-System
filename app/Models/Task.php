<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

final class Task extends Model
{
    protected $table = 'tasks';

    protected $fillable = [
        'employee_id',
        'title',
        'description',
        'status',
        'due_date',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}