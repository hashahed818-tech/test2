<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Model
{
    use HasApiTokens,Notifiable,HasFactory;
    
    protected $fillable = ['name','phone','password','role'];
    protected $hidden = ['password'];

    public function orders(){
 
   return $this->hasMany(Order::class);

    }
    public function favorites(){

    return $this->belongsToMany(Book::class,'favorites')->withTimestamps();

    }
    public function isLibrarian(){

    return $this->role==='librarian';
    }

}
