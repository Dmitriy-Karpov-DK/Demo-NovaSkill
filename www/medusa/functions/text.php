<?php

function decline_word(int $number, array $forms): string
{
    $number = abs($number) % 100;
    $num = $number % 10;

    if ($number > 10 && $number < 20) {
        return $forms[2];
    }

    if ($num > 1 && $num < 5) {
        return $forms[1];
    }

    if ($num == 1) {
        return $forms[0];
    }

    return $forms[2];
}
