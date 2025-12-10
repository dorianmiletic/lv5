<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['nastavnik_id', 'naziv_hr', 'naziv_en', 'zadatak', 'tip_studija'];

public function nastavnik()
{
    return $this->belongsTo(User::class, 'nastavnik_id');
}

public function applications()
{
    return $this->hasMany(Application::class);
}
}
