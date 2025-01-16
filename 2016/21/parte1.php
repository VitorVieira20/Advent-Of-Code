<?php

function readInstructions($filePath) {
    return file($filePath, FILE_IGNORE_NEW_LINES);
}

class Scrambler {
    private $pw;

    public function __construct($pw) {
        $this->pw = str_split($pw);
    }

    public function __toString() {
        return implode('', $this->pw);
    }

    public function swapPositions($x_pos, $y_pos) {
        list($this->pw[$x_pos], $this->pw[$y_pos]) = [$this->pw[$y_pos], $this->pw[$x_pos]];
    }

    public function swapLetters($x, $y) {
        $this->swapPositions(array_search($x, $this->pw), array_search($y, $this->pw));
    }

    public function rotate($x_pos) {
        $x_pos %= count($this->pw);
        $this->pw = array_merge(array_slice($this->pw, -$x_pos), array_slice($this->pw, 0, -$x_pos));
    }

    public function rotateLetter($x) {
        $x_pos = array_search($x, $this->pw);
        if ($x_pos >= 4) {
            $x_pos++;
        }
        $this->rotate($x_pos + 1);
    }

    public function derotateLetter($x) {
        $x_pos = array_search($x, $this->pw);
        if ($x_pos % 2) {
            $rot = - (int)(($x_pos + 1) / 2);
        } elseif ($x_pos) {
            $rot = (6 - $x_pos) / 2;
        } else {
            $rot = -1;
        }
        $this->rotate($rot);
    }

    public function reverse($x_pos, $y_pos) {
        $tmp = array_slice($this->pw, $x_pos, $y_pos - $x_pos + 1);
        $tmp = array_reverse($tmp);
        array_splice($this->pw, $x_pos, $y_pos - $x_pos + 1, $tmp);
    }

    public function move($x_pos, $y_pos) {
        $char = array_splice($this->pw, $x_pos, 1)[0];
        array_splice($this->pw, $y_pos, 0, $char);
    }

    // Função para aplicar as instruções de scramble
    public function scramble($instructions) {
        foreach ($instructions as $instruction) {
            $line = explode(' ', $instruction);
            if (strpos($instruction, 'swap') === 0) {
                $x = $line[2];
                $y = $line[count($line) - 1];
                if ($line[1] == 'position') {
                    $this->swapPositions((int)$x, (int)$y);
                } else {
                    $this->swapLetters($x, $y);
                }
            } elseif (strpos($instruction, 'rotate') === 0) {
                if ($line[1] == 'based') {
                    $this->rotateLetter($line[count($line) - 1]);
                } else {
                    $x_pos = (int)$line[2];
                    if ($line[1] == 'left') {
                        $x_pos *= -1;
                    }
                    $this->rotate($x_pos);
                }
            } elseif (strpos($instruction, 'reverse') === 0) {
                $this->reverse((int)$line[2], (int)$line[4]);
            } elseif (strpos($instruction, 'move') === 0) {
                $x_pos = (int)$line[2];
                $y_pos = (int)$line[5];
                $this->move($x_pos, $y_pos);
            }
        }
    }

    // Função para desfazer o scrambling (unscramble)
    public function unscramble($instructions) {
        $newInstructions = array_reverse($instructions);
        return $newInstructions;
    }
}

$instructions = readInstructions('21/input.txt');

$password = 'abcdefgh';
$scrambler = new Scrambler($password);
$scrambler->scramble($instructions);
echo $scrambler . PHP_EOL;

