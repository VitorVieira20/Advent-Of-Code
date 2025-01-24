<?php

define('INSTRUCTIONS', [
    'snd' => 0, 
    'set' => 1, 
    'add' => 2, 
    'mul' => 3, 
    'mod' => 4, 
    'rcv' => 5, 
    'jgz' => 6
]);
define('SND', 0);
define('SET', 1);
define('ADD', 2);
define('MUL', 3);
define('MOD', 4);
define('RCV', 5);
define('JGZ', 6);

function preprocess($instructions) {
    foreach ($instructions as &$instruction) {
        $instruction['ins'] = INSTRUCTIONS[$instruction['ins']];
        foreach ([0, 1] as $i) {
            $arg = $instruction['arg' . $i] ?? null;
            if ($arg !== null) {
                $instruction['arg' . $i . '_int'] = is_numeric($arg) ? intval($arg) : 0;
                $instruction['arg' . $i . '_reg'] = is_numeric($arg) ? null : $arg;
                $instruction['arg' . $i . '_mode'] = is_numeric($arg) ? 0 : 1;
            } else {
                $instruction['arg' . $i . '_int'] = 0;
                $instruction['arg' . $i . '_reg'] = null;
                $instruction['arg' . $i . '_mode'] = 0;
            }
        }
    }
    return $instructions;
}

function interpret($instructions, $p = 0, $pc = 0, &$reg = null, &$rcvQueue = null, $c = 0) {
    $num = count($instructions);
    $sndQueue = [];
    
    if ($reg === null) {
        $reg = [];
        foreach ($instructions as $ins) {
            if (isset($ins['arg0_reg'])) {
                $reg[$ins['arg0_reg']] = 0;
            }
        }
        $reg['p'] = $p;
    }

    while ($pc >= 0 && $pc < $num) {
        $ins = $instructions[$pc];
        $t = $ins['ins'];
        $a0 = $ins['arg0_mode'] === 0 ? $ins['arg0_int'] : ($reg[$ins['arg0_reg']] ?? 0);
        $a1 = $ins['arg1_mode'] === 0 ? $ins['arg1_int'] : ($reg[$ins['arg1_reg']] ?? 0);

        if ($t === SND) {
            $sndQueue[] = $a0;
            $c++;
        } elseif ($t === SET) {
            $reg[$ins['arg0_reg']] = $a1;
        } elseif ($t === ADD) {
            $reg[$ins['arg0_reg']] += $a1;
        } elseif ($t === MUL) {
            $reg[$ins['arg0_reg']] *= $a1;
        } elseif ($t === MOD) {
            $reg[$ins['arg0_reg']] %= $a1;
        } elseif ($t === RCV) {
            if ($rcvQueue === null) {
                if ($a0 !== 0) {
                    return array_pop($sndQueue);
                }
            } else {
                if (!empty($rcvQueue)) {
                    $reg[$ins['arg0_reg']] = array_shift($rcvQueue);
                } else {
                    return [$pc, $reg, $sndQueue, $c];
                }
            }
        } elseif ($t === JGZ) {
            if ($a0 > 0) {
                $pc += $a1;
                continue;
            }
        }

        $pc++;
    }

    return [-1, $reg, [], $c];
}

function solve($instructions) {
    $instructions = preprocess($instructions);

    $c0 = $c1 = 0;
    $pc0 = $pc1 = 0;
    $reg0 = $reg1 = null;
    $ppc0 = $ppc1 = -1;
    $q0 = $q1 = [];

    while (!($pc0 === $ppc0 && empty($q1) && $pc1 === $ppc1 && empty($q0))) {
        if ($pc0 >= 0) {
            $ppc0 = $pc0;
            [$pc0, $reg0, $q0, $c0] = interpret($instructions, 0, $pc0, $reg0, $q1, $c0);
        }
        if ($pc1 >= 0) {
            $ppc1 = $pc1;
            [$pc1, $reg1, $q1, $c1] = interpret($instructions, 1, $pc1, $reg1, $q0, $c1);
        }
    }

    return [$c0, $c1];
}

function readInstructions($filePath) {
    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $instructions = [];
    foreach ($lines as $line) {
        $parts = preg_split('/\s+/', $line);
        $instructions[] = [
            'ins' => $parts[0],
            'arg0' => $parts[1] ?? null,
            'arg1' => $parts[2] ?? null
        ];
    }
    return $instructions;
}

$input = readInstructions('18/input.txt');

[$c0, $c1] = solve($input);
echo $c1 . PHP_EOL;