<?php

$filePath = "02/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$total = 0;

foreach ($lines as $line) {
    [$rules, $password] = explode(': ', $line);
    [$rule, $char] = explode(' ', $rules);
    [$min, $max] = explode('-', $rule);

    $count = substr_count($password, $char);
    
    if ($count >= $min && $count <= $max) {
        $total++;
    }
}

echo $total . PHP_EOL;