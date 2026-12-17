<?php

declare(strict_types=1);

// Kata: https://www.codewars.com/kata/53af2b8861023f1d88000832/train/php
function areYouPlayingBanjo(string $name): string
{
    return $name . (str_starts_with(strtolower($name), 'r') ? ' plays banjo' : ' does not play banjo');
}
