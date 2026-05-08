<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $primaryKey = 'id_commande';

    protected $fillable = [
        'id_client',
        'total',
        'statut'
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'id_client', 'id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'id_commande', 'id_commande');
    }
}
