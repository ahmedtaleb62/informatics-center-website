<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
     protected $fillable = ['name', 'profile', 'phone', 'code', 'role', 'matiere'];

    // Pour Auth::attempt() avec "code"
    public function getAuthPassword()
    {
        return $this->code;
    }


    public function cours_enseignes()
{
    return $this->hasMany(Course::class); // Professeur
}

public function cours_suivis()
{
    return $this->hasMany(\App\Models\CourseRegistration::class);
}

// Dans app/Models/User.php
public function inscriptions()
{
    return $this->hasMany(CourseRegistration::class);
}



}
