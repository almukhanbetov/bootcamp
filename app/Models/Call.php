<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Call extends Model
{
    protected $fillable = [
        'mentor_session_id',
        'jitsi_room',
        'started_at',
        'ended_at'
    ];
    public function mentorSession()
    {
        return $this->belongsTo(MentorSession::class);
    }
}
