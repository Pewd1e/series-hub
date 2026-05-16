<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    use HasFactory;

    // Дозволяємо масове заповнення цих полів
    protected $fillable = ['series_id', 'user_id', 'score'];

    // Зв'язок з серіалом
    public function series()
    {
        return $this->belongsTo(Series::class);
    }

    // Зв'язок з користувачем
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}