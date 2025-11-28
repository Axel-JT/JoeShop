<?php

namespace App\Models;

use App\Models\Panier;
use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PanierItems extends Model
{

     use  HasFactory;

     
    protected $fillable = [
        'id_panier',
        'id_produit',
        'quantite',
        'prix_unitaire',
    ];

     public function panier()
    {
        return $this->belongsTo(Panier::class);
    }

    public function produit()
    {
        return $this->belongsTo(Product::class);
    }


}
