<?php
namespace App\Models;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'category_id',
        'title',
        'description',
        'price',
        'image',
    ];
    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
    public function users()
    {
        return $this->belongsToMany(User::class, 'panier', 'product_id', 'user_id')
            ->withPivot('quantity')
            ->withTimestamps();
    }
    
    public function lignecommandes()
    {
        return $this->hasMany(Lignecommande::class);
    }
}

