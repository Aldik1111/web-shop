<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transactions extends Model
{
    public $fillable = [
        'sender_id', 'recepient_id', 'order_id', 'type', 'amount'
    ];
    public function sender_id(){
        return $this->BelongsTo(User::class);
    }
    
    public function recepient_id(){
        return $this->BelongsTo(User::class);
    }

    public function order(){
        return $this->belongsTo(Order::class);
    }
}
