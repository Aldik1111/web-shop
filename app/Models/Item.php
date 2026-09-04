<?php

namespace App\Models;

use App\HasStatus;
use App\ItemStatus;
use Illuminate\Database\Eloquent\Model;
use Override;

class Item extends Model implements HasStatus
{
    protected $fillable = ['category_id', 'name', 'description', 'stock', 'price', 'image'];

    protected function casts():array{
        return [
            'status' => ItemStatus::class,
        ];
    }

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
        
        return $this->status->value;
    }
    
    #[Override]
    public function isActive(): bool
    {
        return $this->status->isActive();
    }
}
