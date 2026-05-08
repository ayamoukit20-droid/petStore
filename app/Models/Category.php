<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $primaryKey = 'id_categorie';

    protected $fillable = ['nom_categorie', 'description', 'image'];

    public function products()
    {
        return $this->hasMany(Product::class, 'id_categorie', 'id_categorie');
    }
}
