<?php

namespace App\Service;

class PasswordGenerator
{
    private function oneLetterRandomGenerator(bool $useNumbers, bool $useSymbols): string
    {
        $letters = 'abcdefghijklmnopqrstuvwxyz';
        $capitals = strtoupper($letters);
        $symbols = "!@#$%^&*_-><.";
        $numbers = "0123456789";
        $start = 0;
        $result = $capitals . $letters;
        if ($useNumbers) {
            $result .= $numbers;
        }
        if ($useSymbols) {
            $result .= $symbols;
        }
        $finish = strlen($result) - 1;

        return $result[rand($start, $finish)];
    }

    public function repeatPassword(int $count, bool $useNumbers, bool $useSymbols): string
    {
        $password = "";
        for ($i = 0; $i < $count; $i++) {
            $password .= $this->oneLetterRandomGenerator($useNumbers, $useSymbols);
        }
        return $password;
    }
}