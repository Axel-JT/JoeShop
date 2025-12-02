<?php

namespace App\Models;

use App\Models\Command;
use App\Models\Product;
use App\Models\LigneDeCommand;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LigneDeCommand extends Model
{
    use HasFactory;

    protected $fillable = [
        'commands_id',
        'products_id',
        'price',
        'quantity',
    ];

    public function command()
    {
        return $this->belongsTo(Command::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

}
