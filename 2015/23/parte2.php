<?php

$filePath = "23/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$instructions = [];

foreach ($lines as $line) {
    if (str_starts_with($line, "jmp")) {
        [$instruction, $value] = explode(" ", $line);
        $instructions[] = [$instruction, $value];
    } elseif (str_starts_with($line, "j")) {
        [$instruction, $register, $value] = explode(" ", $line);
        $instructions[] = [$instruction, $register[0], $value];
    } else {
        [$instruction, $value] = explode(" ", $line);
        $instructions[] = [$instruction, $value];
    }
}

$a = 1;
$b = 0;

$pointer = 0;

while (true) {
    if ($pointer < 0 || $pointer >= count($instructions)) {
        break;
    }

    $currInstruction = $instructions[$pointer];

    switch ($currInstruction[0]) {
        case "hlf":
            if ($currInstruction[1] == "a") {
                $a /= 2;
            } else {
                $b /= 2;
            }
            $pointer++;
            break;
        case "tpl":
            if ($currInstruction[1] == "a") {
                $a *= 3;
            } else {
                $b *= 3;
            }
            $pointer++;
            break;
        case "inc":
            if ($currInstruction[1] == "a") {
                $a += 1;
            } else {
                $b += 1;
            }
            $pointer++;
            break;
        case "jmp":
            $offset = (int)($currInstruction[1]);
            $pointer += $offset;
            break;
        case "jie":
            if ($currInstruction[1] == "a" && $a % 2 == 0) {
                $offset = (int)($currInstruction[2]);
                $pointer += $offset;
            } elseif ($currInstruction[1] == "b" && $b % 2 == 0) {
                $offset = (int)($currInstruction[2]);
                $pointer += $offset;
            } else {
                $pointer++;
            }
            break;
        case "jio":
            if ($currInstruction[1] == "a" && $a == 1) {
                $offset = (int)($currInstruction[2]);
                $pointer += $offset;
            } elseif ($currInstruction[1] == "b" && $b == 1) {
                $offset = (int)($currInstruction[2]);
                $pointer += $offset;
            } else {
                $pointer++;
            }
            break;
    }
}


echo $b . PHP_EOL;