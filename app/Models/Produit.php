<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $fillable = [
        'nomproduit', 'slug', 'imgproduit','colorproduit','prixproduit', 'materielapplication','dilution', 'nettoyagemateriel', 'hygienesecurite', 'conditionnement',
        'dureeconservation','destination','particularite','caracteristiquetechnique','support','impression','finition','neufanciens',
    ];
    
}
