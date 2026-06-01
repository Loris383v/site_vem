<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mouvement extends Model
{
    protected $fillable = ['date_mouvement', 'type_entree_sortie', 'quantite_minerai_concernee', 'user_id', 'site_id'];

    public function site()
    {
        return $this->belongsTo(Site::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bonTransport()
    {
        return $this->hasOne(BonTransport::class);
    }
}
