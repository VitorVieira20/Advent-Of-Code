<?php

// mariush-github

function parseInput($filePath) {
    return array_map('intval', explode(',', trim(file_get_contents($filePath))));
}

function runIntcode(&$program, $input) {
    $output = [];
    $pointer = 0;
    $relativeBase = 0;

    while (true) {
        $instruction = str_pad($program[$pointer], 5, '0', STR_PAD_LEFT);
        $opcode = intval(substr($instruction, -2));
        $modes = [
            intval($instruction[2]),
            intval($instruction[1]),
            intval($instruction[0])
        ];

        $getParam = function ($index) use (&$program, $pointer, $modes, $relativeBase) {
            $param = $program[$pointer + $index] ?? 0;
            if ($modes[$index - 1] === 0) {
                return $program[$param] ?? 0;
            } elseif ($modes[$index - 1] === 1) {
                return $param;
            } elseif ($modes[$index - 1] === 2) {
                return $program[$relativeBase + $param] ?? 0;
            }
            return 0;
        };

        $writeParam = function ($index, $value) use (&$program, $pointer, $modes, $relativeBase) {
            $param = $program[$pointer + $index] ?? 0;
            if ($modes[$index - 1] === 2) {
                $program[$relativeBase + $param] = $value;
            } else {
                $program[$param] = $value;
            }
        };

        if ($opcode === 99) {
            break;
        } elseif ($opcode === 1) {
            $writeParam(3, $getParam(1) + $getParam(2));
            $pointer += 4;
        } elseif ($opcode === 2) {
            $writeParam(3, $getParam(1) * $getParam(2));
            $pointer += 4;
        } elseif ($opcode === 3) {
            $writeParam(1, array_shift($input));
            $pointer += 2;
        } elseif ($opcode === 4) {
            $output[] = $getParam(1);
            $pointer += 2;
        } elseif ($opcode === 5) {
            $pointer = $getParam(1) !== 0 ? $getParam(2) : $pointer + 3;
        } elseif ($opcode === 6) {
            $pointer = $getParam(1) === 0 ? $getParam(2) : $pointer + 3;
        } elseif ($opcode === 7) {
            $writeParam(3, $getParam(1) < $getParam(2) ? 1 : 0);
            $pointer += 4;
        } elseif ($opcode === 8) {
            $writeParam(3, $getParam(1) === $getParam(2) ? 1 : 0);
            $pointer += 4;
        } elseif ($opcode === 9) {
            $relativeBase += $getParam(1);
            $pointer += 2;
        }
    }

    return $output;
}

function part1($program) {
    $affectedPoints = 0;

    for ($y = 0; $y < 50; $y++) {
        for ($x = 0; $x < 50; $x++) {
            $programCopy = $program;
            $output = runIntcode($programCopy, [$x, $y]);
            if ($output[0] === 1) {
                $affectedPoints++;
            }
        }
    }

    return $affectedPoints;
}

function part2($program) {
    $x = 0;
    $y = 0;

    while (true) {
        $programCopy = $program;
        $output = runIntcode($programCopy, [$x, $y]);
        if ($output[0] === 1) {
            $programCopy = $program;
            $output = runIntcode($programCopy, [$x + 99, $y]);
            if ($output[0] === 1) {
                $programCopy = $program;
                $output = runIntcode($programCopy, [$x, $y + 99]);
                if ($output[0] === 1) {
                    return $x * 10000 + $y;
                }
            }
            $x++;
        } else {
            $y++;
        }
    }
}

$inputFile = "19/input.txt";
$program = parseInput($inputFile);

echo "Part 1: " . part1($program) . PHP_EOL;
echo "Part 2: " . part2($program) . PHP_EOL;
