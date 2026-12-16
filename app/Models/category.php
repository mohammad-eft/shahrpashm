<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class category extends Model
{
    protected $fillable = ['title', 'description', 'parent_id', 'image','show_in_home'];
    public function products()
    {
        return $this->belongsToMany(product::class, 'category_products');
    }
    public function children()
    {
        return $this->hasMany(category::class, 'parent_id')->with('children');
    }
    public function parent()
    {
        return $this->belongsTo(category::class, 'parent_id');
    }
    public function attributes(){
        return $this->hasMany(attribute::class);
    }
    public function discunt_code(){
        return $this->belongsToMany(discunt_code::class,'category_discunt_codes','category_id','discunt_code_id');
    }
}
