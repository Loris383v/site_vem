<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Releve extends Model
{
    protected $fillable = ['date_releve', 'profondeur', 'observations', 'anomalies', 'foreuse_id', 'user_id'];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($releve) {
            $releve->mesures()->delete();
        });
    }

    public function foreuse()
    {
        return $this->belongsTo(Foreuse::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function mesures()
    {
        return $this->hasMany(Mesure::class);
    }
}
