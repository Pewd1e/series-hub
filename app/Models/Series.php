<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Series extends Model
{
    protected $fillable = ['title', 'description', 'streaming_service', 'poster'];

    public function announcements()
    {
        return $this->hasMany(Announcement::class);
    }
    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }
    
    // Метод для вирахування середнього балу
    public function averageRating()
    {
        return round($this->ratings()->avg('score'), 1) ?: 'Немає оцінок';
    }
}
