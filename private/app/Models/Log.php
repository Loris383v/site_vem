<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Log extends Model
{
    protected $fillable = ['contenu', 'user_id', 'type_log_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function typeLog()
    {
        return $this->belongsTo(TypeLog::class);
    }
}
