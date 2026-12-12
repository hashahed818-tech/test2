<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = ['title','category_id','author','quantity','price','description','cover_image'];

    public function category(){

    return $this->belongsTo(Category::class);

    }
    public function orderItems(){

    return $this->hasMany(Order_item::class);

    }
    public function scopeSearch($query,$term){

    return $query->where('title','LIKE','%{term}%')
    ->orWhereHas('category',function($q) use ($term){
        $q->where('name','LIKE','%{term}"%');
    });
    }
}
