<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    public function item(){
        return $this->hasMany(Item::class);
    }

    public function order(){
        return $this->hasMany(Order::class);
    }

    public function sendTransactions(){
        return $this->hasMany(Transactions::class, 'sender_id');
    }

    public function receivedTransactions(){
        return $this->hasMany(Transactions::class, 'recepient_id');
    }

    public function isAdmin(): bool {
        return $this->role === UserRole::Admin;
    }

    public function isStore(): bool {
        return $this->role === UserRole::Store;
    }

    public function isUser(): bool {
        return $this->role === UserRole::User;
    }
}
