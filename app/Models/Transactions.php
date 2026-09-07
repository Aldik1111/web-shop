<?php

namespace App\Models;

use App\TransactionType;
use Illuminate\Database\Eloquent\Model;

class Transactions extends Model
{
    public $fillable = [
        'sender_id', 'recepient_id', 'order_id', 'type', 'amount'
    ];

    protected function casts(): array {
        return [
            'type' =>TransactionType::class,
        ];
    }

    public function sender(){
        return $this->BelongsTo(User::class);
    }
    
    public function recepient(){
        return $this->BelongsTo(User::class);
    }

    public function order(){
        return $this->belongsTo(Order::class);
    }
}
