<?php
function sleepIn(bool $weekday, bool $vacation) {
    return !$weekday || $vacation;
}

// echo sleepIn(false, false) ? 'true' : 'false';

function monkeyTrouble(bool $aSmile, bool $bSmile) {
    return ($aSmile && $bSmile) || (!$aSmile && !$bSmile);
}

// echo monkeyTrouble(false, true) ? 'true' : 'false';

function sumDouble(Int $a, Int $b) {
    return $a == $b ? $a * 4 : $a + $b;
}

// echo sumDouble(3, 4);

function diff21(Int $n) {
    return $n > 21 ? ($n - 21) * 2 : 21 - $n;
}

// echo diff21(50);

function parrotTrouble(bool $talking, Int $hour) {
    return ($talking && $hour < 7) || ($talking && $hour > 20);
}

// echo parrotTrouble(false, 12) ? 'true' : 'false';

function makes10(Int $a, Int $b) {
    return $a == 10 || $b == 10 || $a + $b == 10;
}

// echo makes10(1, 9) ? 'true' : 'false';

function nearHundred(Int $n) {
    return ($n < 111 && $n > 89) || ($n < 211 && $n > 189);
}

// echo nearHundred(89) ? 'true' : 'false';

function posNeg(Int $a, Int $b, bool $negative) {
    return ($a < 0 && $b > 0 && !$negative) || ($a > 0 && $b < 0 && !$negative) || ($a < 0 && $b < 0 && $negative);
}

// echo posNeg(1, -1, false) ? 'true' : 'false';

function notString(String $str) {
    return "not {$str}";
}

// echo notString('bad');

function missingChar(String $str, Int $n) {
    $arr = str_split($str, 1);
    $newArr = [];

    for ($i=0; $i < sizeof($arr); $i++)
        if ($i != $n)
            array_push($newArr, $arr[$i]);
    
    
    return join('', $newArr);
}

// echo missingChar('kitten', 4);

function frontBack(String $str) {
    $arr = str_split($str, 1);

    if (sizeof($arr) == 0)
        return '';

    $f = $arr[0];

    $arr[0] = $arr[sizeof($arr) - 1];
    $arr[sizeof($arr) - 1] = $f;

    return join('', $arr);
}

// echo frontBack('aavj');

function front3(string $str) {
    $letters = substr($str, 0, 3);
    return "{$letters}{$letters}{$letters}";
}

// echo front3('');

function backAround(String $str) {
    $arr = str_split($str, 1);
    $l = $arr[sizeof($arr) - 1];
    $newArr = [];
    
    for ($i=-1; $i < sizeof($arr) + 1; $i++) { 
        $i < 0 || $i > sizeof($arr) - 1 ? array_push($newArr, $l) : array_push($newArr, $arr[$i]);
    }

    return join('', $newArr);
}

// echo backAround('cat');

function or35(Int $n) {
    return $n % 5 == 0 || $n % 3 == 0;
}

// echo or35(18) ? 'true' : 'false';

function startOz(string $str) {
    $x = substr($str, 0, 2);
    $result = '';

    if (substr($x, 0, 1) == 'o')
        $result .= 'o';
    
    if (substr($x, 1, 2) == 'z')
        $result .= 'z';
    
    return $result;
}

// echo startOz('oznic');