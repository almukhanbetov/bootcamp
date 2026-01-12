<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = ['course_id','title','scheduled_at','jitsi_room','type'];

    public function course() {
        return $this->belongsTo(Course::class);
    }
}
