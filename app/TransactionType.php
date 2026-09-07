<?php

namespace App;

enum TransactionType: string
{
    case Payment = "payment";
    case Refund = "refund";
    case Deposit = "deposit";

    public function isPayment(): bool {
        return $this->type === self::Payment;
    }

    public function isRefund(): bool {
        return $this->type === self::Refund;
    }

    public function isDeposit(): bool {
        return $this->type === self::Deposit;
    }
}
