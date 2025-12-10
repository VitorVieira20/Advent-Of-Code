<?php

class Day10
{
    private string $input = __DIR__ . '/input.txt';
    private array $machines = [];

    private function parse(string $inputFile)
    {
        $lines = file($inputFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $this->machines = [];

        foreach ($lines as $line) {
            $data = [];
            
            if (preg_match('/\[([.#]+)\]/', $line, $m)) {
                $mask = 0;
                for ($i=0; $i<strlen($m[1]); $i++) if ($m[1][$i] === '#') $mask |= (1<<$i);
                $data['p1_target'] = $mask;
            } else continue;

            preg_match_all('/\(([\d,]+)\)/', $line, $bm);
            $p1b = []; $p2b = [];
            foreach ($bm[1] as $str) {
                $parts = array_map('intval', explode(',', $str));
                $mask = 0;
                foreach ($parts as $x) $mask |= (1<<$x);
                $p1b[] = $mask;
                $p2b[] = $parts;
            }
            $data['p1_buttons'] = $p1b;
            $data['p2_buttons'] = $p2b;

            if (preg_match('/\{([\d,]+)\}/', $line, $jm)) {
                $data['p2_target'] = array_map('intval', explode(',', $jm[1]));
            } else $data['p2_target'] = [];

            $this->machines[] = $data;
        }
    }


    private function genXor(array $btns): array {
        $states = [0 => 0];
        foreach ($btns as $b) {
            $next = $states;
            foreach ($states as $mask => $c) {
                $nm = $mask ^ $b;
                if (!isset($next[$nm]) || $c+1 < $next[$nm]) $next[$nm] = $c+1;
            }
            $states = $next;
        }
        return $states;
    }


    private function solveMachineRecursive(array $targets, array $buttons): int
    {
        $numEq = count($targets);
        $numVars = count($buttons);
        
        for ($c=0; $c<$numVars; $c++) {
            $col = array_fill(0, $numEq, 0);
            foreach ($buttons[$c] as $r) $col[$r] = 1;
            $matrix[$c] = $col;
        }

        $sys = [];
        for ($r=0; $r<$numEq; $r++) {
            $row = [];
            for ($c=0; $c<$numVars; $c++) $row[] = in_array($r, $buttons[$c]) ? 1 : 0;
            $row[] = $targets[$r];
            $sys[] = $row;
        }

        $pivotRow = 0;
        $pivots = [];

        for ($c=0; $c<$numVars && $pivotRow<$numEq; $c++) {
            $sel = -1;
            for ($r=$pivotRow; $r<$numEq; $r++) {
                if ($sys[$r][$c] != 0) { $sel = $r; break; }
            }
            if ($sel === -1) continue;

            if ($sel !== $pivotRow) {
                $tmp = $sys[$sel]; $sys[$sel] = $sys[$pivotRow]; $sys[$pivotRow] = $tmp;
            }
            
            for ($r=0; $r<$numEq; $r++) {
                if ($r !== $pivotRow && abs($sys[$r][$c]) > 1e-9) {
                    $factor = $sys[$r][$c] / $sys[$pivotRow][$c];
                    for ($k=$c; $k<=$numVars; $k++) {
                        $sys[$r][$k] -= $factor * $sys[$pivotRow][$k];
                    }
                }
            }
            
            $div = $sys[$pivotRow][$c];
            for ($k=$c; $k<=$numVars; $k++) $sys[$pivotRow][$k] /= $div;

            $pivots[$c] = $pivotRow;
            $pivotRow++;
        }

        for ($r=0; $r<$numEq; $r++) {
            $allZero = true;
            for ($c=0; $c<$numVars; $c++) if (abs($sys[$r][$c]) > 1e-9) $allZero = false;
            if ($allZero && abs($sys[$r][$numVars]) > 1e-9) return -1;
        }

        $freeVars = [];
        for ($c=0; $c<$numVars; $c++) if (!isset($pivots[$c])) $freeVars[] = $c;

        if (empty($freeVars)) {
            $presses = 0;
            foreach ($pivots as $c => $r) {
                $val = $sys[$r][$numVars];
                if ($val < -1e-9 || abs($val - round($val)) > 1e-9) return -1;
                $presses += round($val);
            }
            return (int)$presses;
        }

        $bestSum = PHP_INT_MAX;
        
        $recurse = function($idx, $currentFrees) use (&$recurse, &$bestSum, $freeVars, $sys, $pivots, $numVars) {
            if ($idx == count($freeVars)) {
                $sum = array_sum($currentFrees);
                $valid = true;
                
                foreach ($pivots as $pCol => $pRow) {
                    $val = $sys[$pRow][$numVars];
                    foreach ($freeVars as $i => $fCol) {
                        $val -= $sys[$pRow][$fCol] * $currentFrees[$i];
                    }
                    
                    if ($val < -1e-9 || abs($val - round($val)) > 1e-9) {
                        $valid = false; break;
                    }
                    $sum += round($val);
                }
                
                if ($valid && $sum < $bestSum) $bestSum = (int)$sum;
                return;
            }
            
            for ($v = 0; $v <= 200; $v++) {
                $currentFrees[$idx] = $v;
                if (array_sum($currentFrees) >= $bestSum) break; // Pruning
                $recurse($idx + 1, $currentFrees);
            }
        };
        
        $recurse(0, array_fill(0, count($freeVars), 0));

        return ($bestSum === PHP_INT_MAX) ? -1 : $bestSum;
    }


    public function solvePart1(): string
    {
        $this->parse($this->input);
        $total = 0;
        foreach ($this->machines as $m) {
            $target = $m['p1_target'];
            $btns = $m['p1_buttons'];
            $mid = intdiv(count($btns), 2);
            
            $left = $this->genXor(array_slice($btns, 0, $mid));
            $right = $this->genXor(array_slice($btns, $mid));
            
            $min = PHP_INT_MAX;
            foreach ($right as $rmask => $rclicks) {
                $needed = $target ^ $rmask;
                if (isset($left[$needed])) {
                    $min = min($min, $left[$needed] + $rclicks);
                }
            }
            if ($min !== PHP_INT_MAX) $total += $min;
        }
        return "Part 1: $total";
    }

    
    public function solvePart2(): string
    {
        if (empty($this->machines)) $this->parse($this->input);
        
        $total = 0;
        foreach ($this->machines as $idx => $m) {
            if (empty($m['p2_target'])) continue;
            
            $res = $this->solveMachineRecursive($m['p2_target'], $m['p2_buttons']);
            
            if ($res !== -1) {
                $total += $res;
            }
        }
        return "Part 2: $total";
    }
}

$solver = new Day10();
echo $solver->solvePart1() . PHP_EOL;
echo $solver->solvePart2() . PHP_EOL;