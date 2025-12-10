<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',               // ← ovo smo dodali
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // OVO JE KLJUČNO – DODAJ OVE METODE
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isNastavnik()
    {
        return $this->role === 'nastavnik';
    }

    public function isStudent()
    {
        return $this->role === 'student';
    }

    // Relacije (koristimo kasnije)
    public function tasks()
    {
        return $this->hasMany(Task::class, 'nastavnik_id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class, 'student_id');
    }
}