<?php

$filePath = "02/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$data = explode(',', $lines[0]);

$data[1] = 12;
$data[2] = 2;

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

echo $data[0] . PHP_EOL;
