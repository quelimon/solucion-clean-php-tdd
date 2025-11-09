<?php

use \PHPUnit\Framework\TestCase;

class FizzBuzz
{
    public function execute($value)
    {
        if ($value % 15 == 0) {
            return 'fizzbuzz';
        }

        if ($value % 5 == 0) {
            return 'buzz';
        }

        if ($value % 3 == 0) {
            return 'fizz';
        }

        return $value;
    }
}
