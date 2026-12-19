<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pack extends Model
{
    protected $fillable = [
        'title',
        'summary',
        'description',
        'primary_price',
        'third_price',
        'secondary_price',
        'iamge',
        'is_active',
        'quantity',
        'show_in_home',
    ];

    public function gallery()
    {
        return $this->hasMany(packGallery::class);
    }

    // public function products(){
    //     return $this->belongsToMany(product::class, 'product_packs');
    // }

    public function products()
    {
        return $this
            ->belongsToMany(product::class, 'product_packs')
            ->withPivot('product_feature_value_id');
    }

    public function carts()
    {
        return $this->hasMany(carts::class);
    }
}
