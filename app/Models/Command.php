<?php

namespace App\Models;

use App\Models\User;
use App\Models\Panier;
use App\Models\Command;
use App\Models\LigneDeCommand;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Command extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'panier_id',
        'total_price',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ligneDeCommandes()
    {
        return $this->hasMany(LigneDeCommand::class);
    }

    public function panier()
    {
        return $this->belongsTo(Panier::class);
    }
}
