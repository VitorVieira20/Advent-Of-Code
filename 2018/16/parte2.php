<?php

$filePath = "16/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$programs = [];
$commands = [];
for ($i = 0; $i < count($lines); $i++) {
    if (preg_match('/Before: \[(\d+), (\d+), (\d+), (\d+)]/', $lines[$i], $matchesBefore)) {
        [$opcode, $A, $B, $C] = array_map('intval', explode(' ', trim($lines[$i + 1])));

        preg_match('/After:  \[(\d+), (\d+), (\d+), (\d+)]/', $lines[$i + 2], $matchesAfter);

        $programs[] = [
            "before" => [(int)$matchesBefore[1], (int)$matchesBefore[2], (int)$matchesBefore[3], (int)$matchesBefore[4]],
            "after" => [(int)$matchesAfter[1], (int)$matchesAfter[2], (int)$matchesAfter[3], (int)$matchesAfter[4]],
            "instruction" => [(int)$opcode, (int)$A, (int)$B, (int)$C],
            "count" => 0,
            "opcodes" => []
        ];

        $i += 2;
    } elseif (preg_match('/^\d+ \d+ \d+ \d+$/', $lines[$i])) {
        [$opcode, $A, $B, $C] = array_map('intval', explode(' ', trim($lines[$i])));
        $commands[] = [$opcode, $A, $B, $C];
    }
}

$instructions = ['addr', 'addi', 'mulr', 'muli', 'banr', 'bani', 'borr', 'bori', 'setr', 'seti', 'gtir', 'gtri', 'gtrr', 'eqir', 'eqri', 'eqrr'];

foreach ($instructions as $instruction) {
    foreach ($programs as $index => $program) {
        $before = $program["before"];
        $after = $program["after"];
        [$opcode, $A, $B, $C] = $program["instruction"];

        switch ($instruction) {
            case "addr":
                $regA = $before[$A];
                $regB = $before[$B];

                if ($after[$C] === $regA + $regB) {
                    $programs[$index]["count"] += 1;
                    $programs[$index]["opcodes"][$opcode][] = $instruction;
                }
                break;

            case "addi":
                $regA = $before[$A];
                $regB = $B;

                if ($after[$C] === $regA + $regB) {
                    $programs[$index]["count"] += 1;
                    $programs[$index]["opcodes"][$opcode][] = $instruction;
                }
                break;

            case "mulr":
                $regA = $before[$A];
                $regB = $before[$B];

                if ($after[$C] === $regA * $regB) {
                    $programs[$index]["count"] += 1;
                    $programs[$index]["opcodes"][$opcode][] = $instruction;
                }
                break;

            case "muli":
                $regA = $before[$A];
                $regB = $B;

                if ($after[$C] === $regA * $regB) {
                    $programs[$index]["count"] += 1;
                    $programs[$index]["opcodes"][$opcode][] = $instruction;
                }
                break;

            case "banr":
                $regA = $before[$A];
                $regB = $before[$B];

                if ($after[$C] === ($regA & $regB)) {
                    $programs[$index]["count"] += 1;
                    $programs[$index]["opcodes"][$opcode][] = $instruction;
                }
                break;

            case "bani":
                $regA = $before[$A];
                $regB = $B;

                if ($after[$C] === ($regA & $regB)) {
                    $programs[$index]["count"] += 1;
                    $programs[$index]["opcodes"][$opcode][] = $instruction;
                }
                break;

            case "borr":
                $regA = $before[$A];
                $regB = $before[$B];

                if ($after[$C] === ($regA | $regB)) {
                    $programs[$index]["count"] += 1;
                    $programs[$index]["opcodes"][$opcode][] = $instruction;
                }
                break;

            case "bori":
                $regA = $before[$A];
                $regB = $B;

                if ($after[$C] === ($regA | $regB)) {
                    $programs[$index]["count"] += 1;
                    $programs[$index]["opcodes"][$opcode][] = $instruction;
                }
                break;

            case "setr":
                $regA = $before[$A];

                if ($after[$C] === $regA) {
                    $programs[$index]["count"] += 1;
                    $programs[$index]["opcodes"][$opcode][] = $instruction;
                }
                break;

            case "seti":
                $valA = $A;

                if ($after[$C] === $valA) {
                    $programs[$index]["count"] += 1;
                    $programs[$index]["opcodes"][$opcode][] = $instruction;
                }
                break;

            case "gtir":
                $valA = $A;
                $regB = $before[$B];

                if ($after[$C] === ($valA > $regB ? 1 : 0)) {
                    $programs[$index]["count"] += 1;
                    $programs[$index]["opcodes"][$opcode][] = $instruction;
                }
                break;

            case "gtri":
                $regA = $before[$A];
                $valB = $B;

                if ($after[$C] === ($regA > $valB ? 1 : 0)) {
                    $programs[$index]["count"] += 1;
                    $programs[$index]["opcodes"][$opcode][] = $instruction;
                }
                break;

            case "gtrr":
                $regA = $before[$A];
                $regB = $before[$B];

                if ($after[$C] === ($regA > $regB ? 1 : 0)) {
                    $programs[$index]["count"] += 1;
                    $programs[$index]["opcodes"][$opcode][] = $instruction;
                }
                break;

            case "eqir":
                $valA = $A;
                $regB = $before[$B];

                if ($after[$C] === ($valA === $regB ? 1 : 0)) {
                    $programs[$index]["count"] += 1;
                    $programs[$index]["opcodes"][$opcode][] = $instruction;
                }
                break;

            case "eqri":
                $regA = $before[$A];
                $valB = $B;

                if ($after[$C] === ($regA === $valB ? 1 : 0)) {
                    $programs[$index]["count"] += 1;
                    $programs[$index]["opcodes"][$opcode][] = $instruction;
                }
                break;

            case "eqrr":
                $regA = $before[$A];
                $regB = $before[$B];

                if ($after[$C] === ($regA === $regB ? 1 : 0)) {
                    $programs[$index]["count"] += 1;
                    $programs[$index]["opcodes"][$opcode][] = $instruction;
                }
                break;
        }
    }
}

$opcodes = [];

while (true) {
    if (count($opcodes) === 16) {
        break;
    }

    foreach ($programs as $pIndex => $program) {
        $key = array_key_first($program["opcodes"]);
        if (count($program["opcodes"][$key]) === 1) {
            $another = array_key_first($program["opcodes"][$key]);
            $opcodes[$key] = $program["opcodes"][$key][$another];
        } else {
            foreach ($program["opcodes"][$key] as $pOpcode => $opcode) {
                foreach ($opcodes as $oKey => $oValue) {
                    if ($opcode === $oValue) {
                        unset($programs[$pIndex]["opcodes"][$key][$pOpcode]);
                    }
                }
            }
        }
    }
}

$registers = [0, 0, 0, 0];

foreach ($commands as [$opcode, $A, $B, $C]) {
    switch ($opcodes[$opcode]) {
        case "addr":
            $regA = $registers[$A];
            $regB = $registers[$B];
            $registers[$C] = $regA + $regB;
            break;

        case "addi":
            $regA = $registers[$A];
            $regB = $B;

            $registers[$C] = $regA + $regB;
            break;

        case "mulr":
            $regA = $registers[$A];
            $regB = $registers[$B];

            $registers[$C] = $regA * $regB;
            break;

        case "muli":
            $regA = $registers[$A];
            $regB = $B;

            $registers[$C] = $regA * $regB;
            break;

        case "banr":
            $regA = $registers[$A];
            $regB = $registers[$B];

            $registers[$C] = ($regA & $regB);
            break;

        case "bani":
            $regA = $registers[$A];
            $regB = $B;

            $registers[$C] = ($regA & $regB);
            break;

        case "borr":
            $regA = $registers[$A];
            $regB = $registers[$B];

            $registers[$C] = ($regA | $regB);
            break;

        case "bori":
            $regA = $registers[$A];
            $regB = $B;

            $registers[$C] = $regA | $regB;
            break;

        case "setr":
            $regA = $registers[$A];

            $registers[$C] = $regA;
            break;

        case "seti":
            $valA = $A;

            $registers[$C] = $valA;
            break;

        case "gtir":
            $valA = $A;
            $regB = $registers[$B];

            $registers[$C] = ($valA > $regB ? 1 : 0);
            break;

        case "gtri":
            $regA = $registers[$A];
            $valB = $B;

            $registers[$C] = ($regA > $valB ? 1 : 0);
            break;

        case "gtrr":
            $regA = $registers[$A];
            $regB = $registers[$B];

            $registers[$C] = ($regA > $regB ? 1 : 0);
            break;

        case "eqir":
            $valA = $A;
            $regB = $registers[$B];

            $registers[$C] = ($valA === $regB ? 1 : 0);
            break;

        case "eqri":
            $regA = $registers[$A];
            $valB = $B;

            $registers[$C] = ($regA === $valB ? 1 : 0);
            break;

        case "eqrr":
            $regA = $registers[$A];
            $regB = $registers[$B];

            $registers[$C] = ($regA === $regB ? 1 : 0);
            break;
    }
}

echo $registers[0] . PHP_EOL;