<?php

namespace App;

enum UserRole: string
{
    case User = 'user';
    case Store = 'store';
    case Admin = 'admin';

    public function label(): string
    {
        return match($this) {
            self::User => 'User',
            self::Store => 'Store',
            self::Admin => 'Admin',
        };
    }
}
