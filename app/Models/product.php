<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    protected $fillable = [
        'title',
        'description',
        'summary',
        'primary_price',
        'secondary_price',
        'third_price',
        'count',
        'show_in_home',
        'weight',
    ];

    public function media()
    {
        return $this->hasMany(product_media::class);
    }

    public function categories()
    {
        return $this->belongsToMany(category::class, 'category_products');
    }

    public function attributes()
    {
        return $this->hasMany(product_attributes::class);
    }

    public function carts()
    {
        return $this->hasMany(carts::class);
    }

    public function packs()
    {
        return $this->belongsToMany(pack::class, 'product_packs');
    }

    public function productAttributes()
    {
        return $this->hasMany(product_attributes::class);
    }

    public function packages()
    {
        return $this->hasMany(package::class);
    }

    public function packageAttributes()
    {
        return $this->hasMany(package_attribute::class);
    }

    public function productFeatures()
    {
        return $this
            ->hasMany(ProductFeature::class, 'product_id')
            ->whereNull('parent_value_id')
            ->orderBy('sort_order');
    }

    public function discunt_code()
    {
        return $this->belongsToMany(discunt_code::class, 'product_discunt_codes', 'product_id', 'discunt_code_id');
    }

    public function brand()
    {
        return $this->belongsTo(brand::class);
    }
}
