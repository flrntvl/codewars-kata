<?php

declare(strict_types=1);

// Kata: https://www.codewars.com/kata/55edaba99da3a9c84000003b/train/php
function divisibleBy(array $numbers, int $divisor): array
{
    return array_values(array_filter($numbers, fn (int $number) => $number % $divisor === 0));
}
