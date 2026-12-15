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
}
