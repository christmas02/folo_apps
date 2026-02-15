<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evenement extends Model
{
    //
    protected $fillable = [
        'id_user', 'matricule', 'nom','lieu','date','heure','description','	path','token_lien'
    ];
}
