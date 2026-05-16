<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = ['series_id', 'headline', 'content'];

    public function series()
    {
        return $this->belongsTo(Series::class);
    }
}