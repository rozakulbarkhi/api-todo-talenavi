<?php

namespace App\Models;

use App\TodoPriority;
use App\TodoStatus;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    use HasUlids;
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'title',
        'assignee',
        'due_date',
        'time_tracked',
        'status',
        'priority',
    ];

    protected $casts = [
        'due_date' => 'date:Y-m-d',
        'time_tracked' => 'float',
        'priority' => TodoPriority::class,
        'status' => TodoStatus::class,
    ];
}
