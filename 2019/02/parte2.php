<?php

$filePath = "02/input.txt";

$target = 19690720;

for ($i = 0; $i < 100; $i++) {
    for ($j = 0; $j < 100; $j++) {
        $value = output($filePath, $i, $j);

        if ($value === $target) {
            echo (100 * $i + $j) . PHP_EOL;
            break 2;
        }
    }
}

function output($filePath, $i, $j)
{
    $lines = file($filePath, FILE_IGNORE_NEW_LINES);

    $data = explode(',', $lines[0]);

    $data[1] = $i;
    $data[2] = $j;

    $pointer = 0;
    while (true) {
        $opcode = (int)$data[$pointer];

        if ($opcode === 1) {
            $index1 = $pointer + 1;
            $index2 = $pointer + 2;
            $index3 = $pointer + 3;

            $n1 = $data[$index1];
            $n2 = $data[$index2];
            $n3 = $data[$index3];


            $val1 = $data[$n1];
            $val2 = $data[$n2];
            $data[$n3] = $val1 + $val2;
            $pointer += 4;
        } elseif ($opcode === 2) {
            $index1 = $pointer + 1;
            $index2 = $pointer + 2;
            $index3 = $pointer + 3;

            $n1 = $data[$index1];
            $n2 = $data[$index2];
            $n3 = $data[$index3];


            $val1 = $data[$n1];
            $val2 = $data[$n2];
            $data[$n3] = $val1 * $val2;
            $pointer += 4;
        } else {
            break;
        }
    }

    return $data[0];
}