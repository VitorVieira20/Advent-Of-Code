<?php

// This solution works for example inputs but for the actual challenge input it will take a while

$filePath = "17/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$registers = $outputs = $instructions = [];

foreach ($lines as $line) {
    if (str_starts_with($line, 'Register')) {
        preg_match('/Register (\w+)/', $line, $matches);
        $value = explode(': ', $line)[1];
        $registers[$matches[1]] = (int)$value;
    } else {
        $info = explode(',', (explode(': ', $line)[1]));
        $index = 0;
        for ($i = 0; $i < count($info); $i += 2) {
            $instructions[$index] = [(int)$info[$i], (int)$info[$i + 1]];
            $index++;
        }
    }
}

function combo($operand, $a, $b, $c) {
    if ($operand >= 0 && $operand <= 3) return $operand;
    if ($operand == 4) return $a;
    if ($operand == 5) return $b;
    if ($operand == 6) return $c;
}

function executeInstruction($opcode, $operand, &$registers, &$outputs, &$pointer) {
    $a = $registers["A"];
    $b = $registers["B"];
    $c = $registers["C"];

    switch ($opcode) {
        case 0: // adv
            $a = $a >> combo($operand, $a, $b, $c);
            $registers["A"] = $a;
            break;
        case 1: // bxl
            $b = $b ^ $operand;
            $registers["B"] = $b;
            break;
        case 2: // bst
            $b = combo($operand, $a, $b, $c) % 8;
            $registers["B"] = $b;
            break;
        case 3: // jnz
            if ($a !== 0) {
                $pointer = $operand;
                return;
            }
            break;
        case 4: // bxc
            $b = $b ^ $c;
            $registers["B"] = $b;
            break;
        case 5: // out 
            $outputValue = combo($operand, $a, $b, $c) % 8;
            $outputs[] = $outputValue;
            break;
        case 6: // bdv
            $b = $a >> combo($operand, $a, $b, $c);
            $registers["B"] = $b;
            break;
        case 7: // cdv
            $c = $a >> combo($operand, $a, $b, $c);
            $registers["C"] = $c;
            break;
    }
    $pointer++;
}


$a = 0;
$program = [];

foreach ($instructions as [$opcode, $operand]) {
    $program[] = $opcode;
    $program[] = $operand;
}

$program = implode(",", $program);

while (true) {
    
    $registersCopy = $registers;
    $registersCopy["A"] = $a;
    
    $pointer = 0;

    while ($pointer < count($instructions)) {
        [$opcode, $operand] = $instructions[$pointer];
        executeInstruction($opcode, $operand, $registersCopy, $outputs, $pointer);
    }


    if ($program == implode(",", $outputs)) {
        break;
    }

    $a++;
    $outputs = [];
}

echo $a . PHP_EOL;
