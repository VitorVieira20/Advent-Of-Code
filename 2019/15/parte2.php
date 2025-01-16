<?php

class Computer
{
    private $prog;
    private $ip = 0;
    private $base = 0;

    public function __construct($prog = null)
    {
        $this->prog = $prog;
    }

    public function parseInstruction($i)
    {
        $i = (string)$i;
        $opcode = (int)substr($i, -1);
        $mode1 = (strlen($i) > 2) ? (int)substr($i, -3, 1) : 0;
        $mode2 = (strlen($i) > 3) ? (int)substr($i, -4, 1) : 0;
        $mode3 = (strlen($i) > 4) ? (int)substr($i, -5, 1) : 0;

        return [$opcode, $mode1, $mode2, $mode3];
    }

    public function readValue($op, $mode)
    {
        if ($mode == 0) {
            return $this->prog[$op];
        } elseif ($mode == 1) {
            return $op;
        } elseif ($mode == 2) {
            return $this->prog[$this->base + $op];
        }
    }

    public function readWriteAddress($op, $mode)
    {
        if ($mode == 2) {
            return $op + $this->base;
        } else {
            return $op;
        }
    }

    public function isHalt()
    {
        return $this->prog[$this->ip] == 99;
    }

    public function runStep($inp)
    {
        while ($this->prog[$this->ip] != 99) {
            [$opcode, $mode1, $mode2, $mode3] = $this->parseInstruction($this->prog[$this->ip]);

            if ($opcode == 1) {
                $op1 = $this->prog[$this->ip + 1];
                $op2 = $this->prog[$this->ip + 2];
                $op3 = $this->prog[$this->ip + 3];
                $this->prog[$this->readWriteAddress($op3, $mode3)] = $this->readValue($op1, $mode1) + $this->readValue($op2, $mode2);
                $this->ip += 4;
            } elseif ($opcode == 2) {
                $op1 = $this->prog[$this->ip + 1];
                $op2 = $this->prog[$this->ip + 2];
                $op3 = $this->prog[$this->ip + 3];
                $this->prog[$this->readWriteAddress($op3, $mode3)] = $this->readValue($op1, $mode1) * $this->readValue($op2, $mode2);
                $this->ip += 4;
            } elseif ($opcode == 3) {
                $op1 = $this->prog[$this->ip + 1];
                $this->prog[$this->readWriteAddress($op1, $mode1)] = $inp;
                $this->ip += 2;
            } elseif ($opcode == 4) {
                $op1 = $this->readValue($this->prog[$this->ip + 1], $mode1);
                $this->ip += 2;
                return $op1;
            } elseif ($opcode == 5) {
                $op1 = $this->prog[$this->ip + 1];
                $op2 = $this->prog[$this->ip + 2];
                if ($this->readValue($op1, $mode1) != 0) {
                    $this->ip = $this->readValue($op2, $mode2);
                } else {
                    $this->ip += 3;
                }
            } elseif ($opcode == 6) {
                $op1 = $this->prog[$this->ip + 1];
                $op2 = $this->prog[$this->ip + 2];
                if ($this->readValue($op1, $mode1) == 0) {
                    $this->ip = $this->readValue($op2, $mode2);
                } else {
                    $this->ip += 3;
                }
            } elseif ($opcode == 7) {
                $op1 = $this->prog[$this->ip + 1];
                $op2 = $this->prog[$this->ip + 2];
                $op3 = $this->prog[$this->ip + 3];
                if ($this->readValue($op1, $mode1) < $this->readValue($op2, $mode2)) {
                    $this->prog[$this->readWriteAddress($op3, $mode3)] = 1;
                } else {
                    $this->prog[$this->readWriteAddress($op3, $mode3)] = 0;
                }
                $this->ip += 4;
            } elseif ($opcode == 8) {
                $op1 = $this->prog[$this->ip + 1];
                $op2 = $this->prog[$this->ip + 2];
                $op3 = $this->prog[$this->ip + 3];
                if ($this->readValue($op1, $mode1) == $this->readValue($op2, $mode2)) {
                    $this->prog[$this->readWriteAddress($op3, $mode3)] = 1;
                } else {
                    $this->prog[$this->readWriteAddress($op3, $mode3)] = 0;
                }
                $this->ip += 4;
            } elseif ($opcode == 9) {
                $op1 = $this->readValue($this->prog[$this->ip + 1], $mode1);
                $this->base += $op1;
                $this->ip += 2;
            }
        }
    }
}

function bfs1($queue, &$grid)
{
    $d = [1 => [0, 1], 2 => [0, -1], 3 => [-1, 0], 4 => [1, 0]];
    $distToOxygen = 0;
    $ox_x = $ox_y = 0;

    while (count($queue) > 0) {
        [$x, $y, $computer, $dist] = array_shift($queue);
        $grid["$x,$y"] = '.';

        for ($i = 1; $i <= 4; $i++) {
            $newx = $x + $d[$i][0];
            $newy = $y + $d[$i][1];
            if (isset($grid["$newx,$newy"])) continue;

            $c = clone $computer;
            $output = $c->runStep($i);
            if ($output == 0) {
                $grid["$newx,$newy"] = '#';
            } elseif ($output == 1) {
                $queue[] = [$newx, $newy, $c, $dist + 1];
            } elseif ($output == 2) {
                $grid["$newx,$newy"] = 'O';
                $ox_x = $newx;
                $ox_y = $newy;
                $distToOxygen = $dist + 1;
            }
        }
    }

    return [$distToOxygen, $ox_x, $ox_y];
}

function bfs2($queue, &$grid)
{
    $d = [1 => [0, 1], 2 => [0, -1], 3 => [-1, 0], 4 => [1, 0]];
    $maxDist = 0;

    while (count($queue) > 0) {
        [$x, $y, $dist] = array_shift($queue);
        $maxDist = max($maxDist, $dist);
        $grid["$x,$y"] = 'O';

        for ($i = 1; $i <= 4; $i++) {
            $newx = $x + $d[$i][0];
            $newy = $y + $d[$i][1];
            if (!isset($grid["$newx,$newy"])) continue;
            if ($grid["$newx,$newy"] == '#' || $grid["$newx,$newy"] == 'O') continue;

            $queue[] = [$newx, $newy, $dist + 1];
        }
    }

    return $maxDist;
}

$prog = explode(",", file_get_contents('15/input.txt'));
$computer = new Computer($prog);
$queue = [[0, 0, $computer, 0]];

$grid = [];
[$oxygenDistance, $ox_x, $ox_y] = bfs1($queue, $grid);

$maxDistance = bfs2([[$ox_x, $ox_y, 0]], $grid);

echo $maxDistance . PHP_EOL;