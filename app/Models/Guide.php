<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guide extends Model
{
    use HasFactory;

    protected $fillable = [
        'universite',
        'etablissement',
        'filiere',
        'quota_bourse',
        'quota_aide_fpp',
        'mode_entree',
        'bac_recommande',
        'matieres',
        'debouches',
        'type_etablissement',
        'statut',
        'annee_guide',
    ];
}