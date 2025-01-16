<?php

$input = 'ugkcyxxp';

$number = 0;
$found = 0;
$string = '';
$chars = [];
$indexes = [];

while ($found < 8) {
    $hash = md5($input . $number);
    if (str_starts_with($hash, '00000') && is_int((int)$hash[5]) && $hash[5] <= 7 && !in_array($hash[5], $indexes)) {
        $found++;
        $chars[$hash[5]] = $hash[6];
        $indexes[] = $hash[5];
    }
    $number++;
}

ksort($chars);

for ($i = 0; $i <= 7; $i++) {
    $string .= $chars[$i];
}

echo $string . PHP_EOL;