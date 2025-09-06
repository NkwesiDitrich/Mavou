<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role'];

    protected $hidden = ['password'];

   public function registrations()
{
    return $this->hasMany(\App\Models\Registration::class);
}

// Organizer events
public function organizerEvents()
{
    return $this->hasMany(\App\Models\Event::class, 'organizer_id');
}
}
