<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order_item extends Model
{
    protected $fillable = ['order_id','book_id','return_date'];

    public function order(){

    return $this->belongsTo(Order::class);
    }
    public function book(){

    return $this->belongsTo(Book::class);
}
}
