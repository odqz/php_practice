<?php
function sleepIn(bool $weekday, bool $vacation) {
    return !$weekday || $vacation;
}

// $sleepIn = sleepIn(false, false);
// echo $sleepIn ? 'true' : 'false';

function front3(string $str) {
    $letters = substr($str, 0, 3);
    return "{$letters}{$letters}{$letters}";
}

// $front3 = front3('');
// echo $front3;

function startOz(string $str) {
    $x = substr($str, 0, 2);
    $result = '';

    if (substr($x, 0, 1) == 'o')
        $result .= 'o';
    
    if (substr($x, 1, 2) == 'z')
        $result .= 'z';
    
    return $result;
}

// $startOz = startOz('oznic');
// echo $startOz;