<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'total_price',
        'status',
        'item_id',
        'quantity',
        'per_price',
    ];
    public $timestamps = false;

    public function item(){
        return $this->belongsTo(Item::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function isPending(): bool{
        return $this->status === "pending";
    }

    public function isProcessing(): bool {
        return $this->status ===  "processing";
    }

    public function isCancelable(): bool {
        return in_array($this->status, ["pending", "processing"]);
    }
}
