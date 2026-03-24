<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Materiel;
class Ordinateur extends Model
{
   public function Materiel()
    {
        return $this->belongsTo(Materiel::class, 'materiel_id');
    }
}
