<?php

namespace App;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Processing = 'processing';
    case Complete = 'complete';
    case Cancelled = 'cancelled';
    
    public function isPending(): bool {
        return $this === self::Pending;
    }

    public function isProcessing(): bool {
        return $this === self::Processing;
    }

    public function isCancelable(): bool {
        return $this === self::Pending || $this === self::Processing;
    }
}
