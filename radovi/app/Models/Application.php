<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
protected $fillable = ['student_id', 'task_id', 'status'];

public function student() { return $this->belongsTo(User::class, 'student_id'); }
public function task()    { return $this->belongsTo(Task::class); }
}
