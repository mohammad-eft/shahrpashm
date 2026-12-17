<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class orders extends Model
{
    protected $fillable = [
        'address_id',
        'user_id',
        'order_status_id',
        'order_code',
        'description',
        'receipt',
        'onlinePayment',
        'total_weight',
        'cost',
        'discuntCode_id',
        'date',
        'time',
        'shipping_cost',
    ];
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function carts(){
        return $this->hasMany(carts::class, 'order_id');
    }
    public function state(){
        return $this->belongsTo(order_status::class, 'order_status_id');
    }
    
    public function address(){
        return $this->belongsTo(address::class);
    }
}
    