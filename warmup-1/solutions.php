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
    return $str == '' ? '' : str_pad($str, strlen($str) + 2, $str[strlen($str) - 1], STR_PAD_BOTH);
}

// echo backAround('cat');

function or35(Int $n) {
    return $n % 5 == 0 || $n % 3 == 0;
}

// echo or35(18) ? 'true' : 'false';

function front22(String $str) {
    return $str == '' ? '' : str_pad($str, strlen($str) + 4, "{$str[0]}{$str[1]}", STR_PAD_BOTH);
}

// echo front22('Ha');

function startHi(String $str) {
    return $str != '' && "{$str[0]}{$str[1]}" == 'hi';
}

// echo startHi('') ? 'true' : 'false';

function icyHot(Int $temp1, Int $temp2) {
    return ($temp1 < 0 && $temp2 > 100) || ($temp1 > 100 && $temp2 < 0);
}

// echo icyHot(120, 120) ? 'true' : 'false';

function in1020(Int $a, Int $b) {
    return ($a  > 9 && $a < 21) || ($b > 9 && $b < 21);
}

// echo in1020(9, 9) ? 'true' : 'false';

function hasTeen(Int $a, Int $b, Int $c) {
    return ($a > 12 && $a < 20) || ($b > 12 && $b < 20) || ($c > 12 && $c < 20);
}

// echo hasTeen(13, 20, 10) ? 'true' : 'false';

function loneTeen(Int $a, Int $b) {
    return ($a > 12 && $a < 20) xor ($b > 12 && $b < 20);
}

// echo loneTeen(13, 99) ? 'true' : 'false';

function delDel(String $str) {
    return "{$str[1]}{$str[2]}{$str[3]}" == 'DEL' ? str_ireplace('del', '', $str) : $str;
}

// echo delDel('adelbc');

function mixStart(String $str) {
    return "{$str[1]}{$str[2]}" == 'ix';
}

// echo mixStart('mix snacks') ? 'true' : 'false';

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

function intMax(Int $a, Int $b, Int $c) {
    return max($a, $b, $c);
}

// echo intMax(1, 2, 3);

function close10(Int $a, Int $b) {
    if (abs(10 - $a) === abs(10 - $b))
        return 0;
    elseif (abs(10 - $a) < abs(10 - $b))
        return $a;
    else
        return $b;
}

// echo close10(0, 20);

function in3050(Int $a, Int $b) {
    return ($a > 29 && $a < 41 && $b > 29 && $b < 41) || ($a > 39 && $a < 51 && $b > 39 && $b < 51);
}

echo in3050(40, 50) ? 'true' : 'false';