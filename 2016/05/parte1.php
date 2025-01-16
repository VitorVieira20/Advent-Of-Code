<?php

$input = 'ugkcyxxp';

$number = 0;
$found = 0;
$string = '';

while ($found < 8) {
    $hash = md5($input . $number);
    if (str_starts_with($hash, '00000')) {
        $found++;
        $string .= $hash[5];
    }
    $number++;
}



echo $string . PHP_EOL;