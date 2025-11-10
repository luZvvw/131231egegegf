<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Application;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = ['first_name', 'last_name', 'email', 'password', 'role'];
    protected $hidden = ['password'];

    public function isOperator() { return $this->role === 'operator'; }
    public function isClient() { return $this->role === 'client'; }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}
