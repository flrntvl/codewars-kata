<?php

declare(strict_types=1);

// Kata: https://www.codewars.com/kata/57e3f79c9cb119374600046b/train/php
function hello(string $name = ''): string
{
    return sprintf('Hello, %s!', empty($name) ? 'World' : ucfirst(strtolower($name)));
}
