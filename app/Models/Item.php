<?php

namespace App\Models;

use App\HasStatus;
use Illuminate\Database\Eloquent\Model;
use Override;

class Item extends Model implements HasStatus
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

    #[Override]
    public function getStatus(): string
    {
        
        return $this->status;
    }
    
    #[Override]
    public function isActive(): bool
    {
        return $this->status ==='active';
    }
}
