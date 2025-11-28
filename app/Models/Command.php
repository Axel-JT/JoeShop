<?php

namespace App\Models;

use App\Models\User;
use App\Models\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Command extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'total_price',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ligneDeCommandes()
    {
        return $this->hasMany(LigneDeCommande::class);
    }
}
