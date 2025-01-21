<?php 
class Model
{
    private array $clay = [];
    private array $still = [];
    private array $flowing = [];
    private array $queue = [];
    private array $grid = [];
    private int $x0, $x1, $y0, $y1;

    public function __construct(array $lines)
    {
        foreach ($lines as $line) {
            preg_match_all('/\d+/', $line, $matches);
            [$a, $b0, $b1] = array_map('intval', $matches[0]);
            for ($b = $b0; $b <= $b1; $b++) {
                if ($line[0] === 'x') {
                    $this->clay[] = [$a, $b];
                } else {
                    $this->clay[] = [$b, $a];
                }
            }
        }

        $this->x0 = min(array_map(fn($c) => $c[0], $this->clay));
        $this->x1 = max(array_map(fn($c) => $c[0], $this->clay));
        $this->y0 = min(array_map(fn($c) => $c[1], $this->clay));
        $this->y1 = max(array_map(fn($c) => $c[1], $this->clay));

        for ($y = $this->y0; $y <= $this->y1; $y++) {
            for ($x = $this->x0; $x <= $this->x1; $x++) {
                $this->grid[$y][$x] = '.';
            }
        }

        foreach ($this->clay as [$x, $y]) {
            $this->grid[$y][$x] = '#';
        }
    }

    public function run(int $x, int $y): void
    {
        $this->queue[] = ['fall', $x, $y];
        while (!empty($this->queue)) {
            [$func, $x, $y] = array_pop($this->queue);
            $this->{$func}($x, $y);
        }
    }

    public function countWater(): int
    {
        $count = 0;

        for ($y = $this->y0; $y <= $this->y1; $y++) {
            for ($x = $this->x0; $x <= $this->x1; $x++) {
                if ($this->grid[$y][$x] === '~' || $this->grid[$y][$x] === '|') {
                    $count++;

                }
            }
        }

        return $count;
    }

    private function stop(int $x, int $y): bool
    {
        return in_array([$x, $y], $this->clay, true);
    }

    private function pile(int $x, int $y): bool
    {
        return in_array([$x, $y], $this->clay, true) || in_array([$x, $y], $this->still, true);
    }

    private function fall(int $x, int $y): void
    {
        while ($y <= $this->y1 && !$this->pile($x, $y + 1)) {
            $this->flowing[] = [$x, $y];
            $this->grid[$y][$x] = '|';
            $y++;
        }

        if ($y <= $this->y1) {
            $this->flowing[] = [$x, $y];
            $this->grid[$y][$x] = '|';
            $this->queue[] = ['scan', $x, $y];
        }
    }

    private function scan(int $x, int $y): void
    {
        $x0 = $x;
        while ($this->pile($x0, $y + 1) && !$this->stop($x0 - 1, $y)) {
            $x0--;
        }

        $x1 = $x;
        while ($this->pile($x1, $y + 1) && !$this->stop($x1 + 1, $y)) {
            $x1++;
        }

        $stop0 = $this->stop($x0 - 1, $y);
        $stop1 = $this->stop($x1 + 1, $y);

        if ($stop0 && $stop1) {
            for ($i = $x0; $i <= $x1; $i++) {
                $this->still[] = [$i, $y];
                $this->grid[$y][$i] = '~';
            }
            $this->queue[] = ['scan', $x, $y - 1];
        } else {
            for ($i = $x0; $i <= $x1; $i++) {
                $this->flowing[] = [$i, $y];
                $this->grid[$y][$i] = '|';
            }
            if (!$stop0) {
                $this->queue[] = ['fall', $x0, $y];
            }
            if (!$stop1) {
                $this->queue[] = ['fall', $x1, $y];
            }
        }
    }
}

$filePath = "17/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$model = new Model($lines);
$model->run(500, 0);

$model->countWater

() . PHP_EOL;