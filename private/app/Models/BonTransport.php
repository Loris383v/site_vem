<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BonTransport extends Model
{
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['id', 'date_depart', 'destination', 'mouvement_id'];

    public function mouvement()
    {
        return $this->belongsTo(Mouvement::class);
    }
}
