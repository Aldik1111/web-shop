<?php

namespace App;

enum ItemStatus: string 
{
    case Active = "active";
    case Passive = "passive";

    public function isActive(): bool {
        return $this === self::Active;
    }

    public function isPassive(): bool {
        return $this === self::Passive;
    }
}