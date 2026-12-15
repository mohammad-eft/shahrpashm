<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class favorite_product extends Model
{
    public $fillable=[
        'id',
        'user_id',
        'product_id',
    ];
    public function user(){
        return $this->belongsTo(user::class, 'user_id');
    }

    public function product(){
        return $this->belongsTo(Product::class, 'product_id');
    }
}
