<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $primaryKey = 'id_ligne';

    protected $fillable = [
        'id_commande',
        'id_produit',
        'quantite',
        'sous_total'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'id_commande', 'id_commande');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'id_produit', 'id_produit');
    }
}
