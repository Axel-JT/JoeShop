<?php

namespace App\Models;

use App\Models\Panier;
use App\Models\Command;
use App\Models\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'price',
        'image',
    ];

    public function categories()
    {
        return $this->belongsTo(Category::class);
    }

    public function paniers()
    {
        return $this->belongsTo(Panier::class);
    }

    public function lignedecommandes()
    {
        return $this->belongsTo(Lignecommande::class);
    }

    public function commandes()
    {
        return $this->belongsTo(Command::class, 'lignedecommand_id');
    }

    
}
