<?php

namespace App;

interface HasStatus
{
    public function getStatus(): string;
    public function isActive(): bool;
}
