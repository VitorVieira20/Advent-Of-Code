<?php

$filePath = "04/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$passports = [];
$valid = ['byr', 'iyr', 'eyr', 'hgt', 'hcl', 'ecl', 'pid'];
//cid (Country ID)

$index = 0;

foreach ($lines as $line) {
    if ($line === '') {
        $index++;
    } else {
        $data = explode(' ', $line);

        foreach ($data as $value) {
            [$key, $value] = explode(':', $value);
            $passports[$index][] = $key;
        }
    }
}

$total = count($passports);

foreach ($passports as $passport) {
    foreach ($valid as $key) {
        if (!in_array($key, $passport)) {
            $total--;
            break;
        }
    }
}

echo $total . PHP_EOL;