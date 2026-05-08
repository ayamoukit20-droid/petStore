<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $primaryKey = 'id_produit';

    protected $fillable = [
        'nom_produit',
        'description',
        'prix',
        'ancien_prix',
        'stock',
        'image',
        'en_vedette',
        'id_categorie'
    ];

    protected $casts = [
        'en_vedette' => 'boolean',
        'prix' => 'decimal:2',
        'ancien_prix' => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'id_categorie', 'id_categorie');
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class, 'id_produit', 'id_produit');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'id_produit', 'id_produit');
    }
}
