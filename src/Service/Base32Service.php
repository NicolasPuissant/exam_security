<?php

namespace App\Service;

class Base32Service
{
    private $values = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    public function generateRandom($length = 32): string
    {
        $b32String = '';
        for ($i = 0; $i < $length; $i++)
        {
            $b32String .= $this->values[rand(0, strlen($this->values) - 1)];
        }
        return $b32String;
    }
}
