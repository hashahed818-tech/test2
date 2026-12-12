<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['user_id','status','is_paid','delivery_address','payment_method'];
    
    public function user(){

    return $this->belongsTo(User::class);
    }

    public function items(){

    return $this->hasMany(Order_item::class);
    }
}
