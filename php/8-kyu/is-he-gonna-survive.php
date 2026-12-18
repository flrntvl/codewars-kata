<?php

declare(strict_types=1);

// Kata: https://www.codewars.com/kata/59ca8246d751df55cc00014c/train/php
function hero(int $bullets, int $dragons): bool
{
    return intdiv($bullets, 2) >= $dragons;
}
