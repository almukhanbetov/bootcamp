<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['title','description','price','mentor_id','category','level'];

    public function mentor() {
        return $this->belongsTo(User::class,'mentor_id');
    }

    public function lessons() {
        return $this->hasMany(Lesson::class);
    }
}
