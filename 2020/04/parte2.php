<?php

$filePath = "04/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$passports = [];
$valid = ['byr', 'iyr', 'eyr', 'hgt', 'hcl', 'ecl', 'pid'];
sort($valid);

$index = 0;

foreach ($lines as $line) {
    if ($line === '') {
        $index++;
    } else {
        $data = explode(' ', $line);

        foreach ($data as $value) {
            [$key, $value] = explode(':', $value);
            $passports[$index][$key] = $value;
        }
    }
}

$total = 0;

foreach ($passports as $passport) {
    $keys = array_keys($passport);
    $missingFields = array_diff($valid, $keys);
    
    if (!empty($missingFields)) {
        continue;
    }

    if (!($passport['byr'] >= 1920 && $passport['byr'] <= 2002)) {
        continue;
    }

    if (!($passport['iyr'] >= 2010 && $passport['iyr'] <= 2020)) {
        continue;
    }

    if (!($passport['eyr'] >= 2020 && $passport['eyr'] <= 2030)) {
        continue;
    }

    if (!isset($passport['hgt']) || !preg_match('/(\d+)(cm|in)/', $passport['hgt'], $matches)) {
        continue;
    }

    if ($matches[2] === 'cm' && !($matches[1] >= 150 && $matches[1] <= 193)) {
        continue;
    } elseif ($matches[2] === 'in' && !($matches[1] >= 59 && $matches[1] <= 76)) {
        continue;
    }

    if (!preg_match('/^\#[0-9a-f]{6}$/i', $passport['hcl'])) {
        continue;
    }

    if (!in_array($passport['ecl'], ['amb', 'blu', 'brn', 'gry', 'grn', 'hzl', 'oth'])) {
        continue;       
    }

    if (!preg_match('/^\d{9}$/', $passport['pid'])) {
        continue;
    }
    
    $total++;
}

echo $total . PHP_EOL;