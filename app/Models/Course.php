<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'title', 'description', 'price', 'hours', 'image',
        'category_id', 'user_id', 'date_debut', 'date_fin', 'status',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function professeur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function etudiants()
    {
        return $this->belongsToMany(User::class, 'course_user')->withTimestamps();
    }

     public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the category that owns the course
     */


    public function getDureeAttribute()
    {
        if ($this->date_debut && $this->date_fin) {
            return \Carbon\Carbon::parse($this->date_debut)->diffInDays($this->date_fin) . ' jours';
        }
        return 'Non défini';
    }
}

