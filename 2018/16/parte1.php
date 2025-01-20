<?php

$filePath = "16/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$programs = [];

for ($i = 0; $i < count($lines); $i++) {
    if (preg_match('/Before: \[(\d+), (\d+), (\d+), (\d+)]/', $lines[$i], $matchesBefore)) {
        [$opcode, $A, $B, $C] = array_map('intval', explode(' ', trim($lines[$i + 1])));

        preg_match('/After:  \[(\d+), (\d+), (\d+), (\d+)]/', $lines[$i + 2], $matchesAfter);

        $programs[] = [
            "before" => [(int)$matchesBefore[1], (int)$matchesBefore[2], (int)$matchesBefore[3], (int)$matchesBefore[4]],
            "after" => [(int)$matchesAfter[1], (int)$matchesAfter[2], (int)$matchesAfter[3], (int)$matchesAfter[4]],
            "instruction" => [(int)$opcode, (int)$A, (int)$B, (int)$C],
            "count" => 0
        ];

        $i += 2;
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
                }
                break;

            case "addi":
                $regA = $before[$A];
                $regB = $B;

                if ($after[$C] === $regA + $regB) {
                    $programs[$index]["count"] += 1;
                }
                break;

            case "mulr":
                $regA = $before[$A];
                $regB = $before[$B];

                if ($after[$C] === $regA * $regB) {
                    $programs[$index]["count"] += 1;
                }
                break;

            case "muli":
                $regA = $before[$A];
                $regB = $B;

                if ($after[$C] === $regA * $regB) {
                    $programs[$index]["count"] += 1;
                }
                break;

            case "banr":
                $regA = $before[$A];
                $regB = $before[$B];

                if ($after[$C] === ($regA & $regB)) {
                    $programs[$index]["count"] += 1;
                }
                break;

            case "bani":
                $regA = $before[$A];
                $regB = $B;

                if ($after[$C] === ($regA & $regB)) {
                    $programs[$index]["count"] += 1;
                }
                break;

            case "borr":
                $regA = $before[$A];
                $regB = $before[$B];

                if ($after[$C] === ($regA | $regB)) {
                    $programs[$index]["count"] += 1;
                }
                break;

            case "bori":
                $regA = $before[$A];
                $regB = $B;

                if ($after[$C] === ($regA | $regB)) {
                    $programs[$index]["count"] += 1;
                }
                break;

            case "setr":
                $regA = $before[$A];

                if ($after[$C] === $regA) {
                    $programs[$index]["count"] += 1;
                }
                break;

            case "seti":
                $valA = $A;

                if ($after[$C] === $valA) {
                    $programs[$index]["count"] += 1;
                }
                break;

            case "gtir":
                $valA = $A;
                $regB = $before[$B];

                if ($after[$C] === ($valA > $regB ? 1 : 0)) {
                    $programs[$index]["count"] += 1;
                }
                break;

            case "gtri":
                $regA = $before[$A];
                $valB = $B;

                if ($after[$C] === ($regA > $valB ? 1 : 0)) {
                    $programs[$index]["count"] += 1;
                }
                break;

            case "gtrr":
                $regA = $before[$A];
                $regB = $before[$B];

                if ($after[$C] === ($regA > $regB ? 1 : 0)) {
                    $programs[$index]["count"] += 1;
                }
                break;

            case "eqir":
                $valA = $A;
                $regB = $before[$B];

                if ($after[$C] === ($valA === $regB ? 1 : 0)) {
                    $programs[$index]["count"] += 1;
                }
                break;

            case "eqri":
                $regA = $before[$A];
                $valB = $B;

                if ($after[$C] === ($regA === $valB ? 1 : 0)) {
                    $programs[$index]["count"] += 1;
                }
                break;

            case "eqrr":
                $regA = $before[$A];
                $regB = $before[$B];

                if ($after[$C] === ($regA === $regB ? 1 : 0)) {
                    $programs[$index]["count"] += 1;
                }
                break;
        }
    }
}

$total = 0;

foreach ($programs as $program) {
    if ($program["count"] >= 3) {
        $total++;
    }
}

echo $total . PHP_EOL;