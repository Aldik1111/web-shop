<?php

namespace App\Models;

use App\HasStatus;
use App\OrderStatus;
use Illuminate\Database\Eloquent\Model;
use Override;

class Order extends Model implements HasStatus
{
    protected $fillable = [
        'user_id',
        'total_price',
        'status',
        'item_id',
        'quantity',
        'per_price',
    ];

    protected function casts():array {
        return [
            'status' => OrderStatus::class,
        ];
    }

    public function item(){
        return $this->belongsTo(Item::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function transaction(){
        return $this->hasOne(Transactions::class);
    }

    public function isPending(): bool{
        return $this->status->isPending();
    }

    public function isProcessing(): bool {
        return $this->status->isProcessing();
    }

    public function isCancelable(): bool {
        return $this->status->isCancelable();
    }

    #[Override]
    public function getStatus(): string
    {
        return $this->status->value;
    }

    #[Override]
    public function isActive(): bool
    {
        return $this->status->isProcessing();
    }

    public static function createFrom(User $user, Item $item, int $quantity): static {
        return static::create([
            'user_id' => $user->id,
            'item_id' => $item->id,
            'quantity' => $quantity,
            'per_price' => $item->price,
            'total_price' => $item->price * $quantity,
            'status' => OrderStatus::Pending,
        ]);
    }
}
