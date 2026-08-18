<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = ['category_id', 'name', 'description', 'stock', 'price', 'image'];
    public function category(){
        return $this->BelongsTo(Category::class);
    }

    public function user(){
        return $this->BelongsTo(User::class);
    }

    public function order(){
        return $this->hasMany(Order::class);
    }

    public $timestamps = false;
}
