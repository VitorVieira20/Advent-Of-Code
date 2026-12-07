
<?php

class Day07
{
    private string $input = __DIR__ . '/input.txt';

    private array $names = [];
    private array $xEquations = [];
    private array $yEquations = [];

    private const EPSILON = 1e-9;

    private function addName(string $name): void
    {
        $this->names[$name] = true;
    }

    private function addEquation(array &$equations, array $coefficients, float $result): void {
        $normalized = [];

        foreach ($coefficients as $name => $value) {
            $normalized[$name] = ($normalized[$name] ?? 0) + $value;
        }

        $equations[] = [
            'coefficients' => $normalized,
            'result' => $result,
        ];
    }

    private function parse(): void
    {
        $lines = file($this->input, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        if ($lines === false) {
            throw new RuntimeException("Não foi possível ler o ficheiro.");
        }

        $this->names = [];
        $this->xEquations = [];
        $this->yEquations = [];

        foreach ($lines as $line) {
            $parts = explode(' is ', trim($line), 2);

            if (count($parts) !== 2) {
                throw new RuntimeException("Input inválido: $line");
            }

            [$name, $instruction] = $parts;

            $this->addName($name);

            if (preg_match('/^at (-?\d+),(-?\d+)$/', $instruction, $matches)) {
                $x = (int) $matches[1];
                $y = (int) $matches[2];

                $this->addEquation($this->xEquations, [$name => 1], $x);
                $this->addEquation($this->yEquations, [$name => 1], $y);

                continue;
            }

            if (preg_match('/^between ([A-Z]+) and ([A-Z]+)$/', $instruction, $matches)) {
                $left = $matches[1];
                $right = $matches[2];

                $this->addName($left);
                $this->addName($right);

                $this->addEquation($this->xEquations, [$name => 2, $left => -1, $right => -1], 0);
                $this->addEquation($this->yEquations, [$name => 2, $left => -1, $right => -1], 0);

                continue;
            }

            if (preg_match('/^([+-]?\d+),([+-]?\d+) from ([A-Z]+)$/', $instruction, $matches)) {
                $dx = (int) $matches[1];
                $dy = (int) $matches[2];
                $reference = $matches[3];

                $this->addName($reference);

                $this->addEquation($this->xEquations, [$name => 1, $reference => -1], $dx);

                $this->addEquation($this->yEquations, [$name => 1, $reference => -1], $dy);

                continue;
            }

            throw new RuntimeException("Instrução inválida: $line");
        }
    }

    private function solveLinear(array $equations, array $variables, string $target): float {
        $columnIndexes = array_flip($variables);

        if (!isset($columnIndexes[$target])) {
            throw new RuntimeException("A variável $target não existe no sistema.");
        }

        $numberOfVariables = count($variables);

        $matrix = [];

        foreach ($equations as $equation) {
            $row = array_fill(0, $numberOfVariables + 1, 0.0);

            foreach ($equation['coefficients'] as $name => $coefficient) {
                $column = $columnIndexes[$name];
                $row[$column] = $coefficient;
            }

            $row[$numberOfVariables] = $equation['result'];

            $matrix[] = $row;
        }

        $numberOfRows = count($matrix);

        $pivotColumns = [];
        $pivotRow = 0;

        for (
            $column = 0;
            $column < $numberOfVariables && $pivotRow < $numberOfRows;
            $column++
        ) {
            $bestRow = $pivotRow;

            for ($row = $pivotRow + 1; $row < $numberOfRows; $row++) {
                if (abs($matrix[$row][$column]) > abs($matrix[$bestRow][$column])) {
                    $bestRow = $row;
                }
            }

            if (abs($matrix[$bestRow][$column]) < self::EPSILON) {
                continue;
            }

            if ($bestRow !== $pivotRow) {
                [$matrix[$pivotRow], $matrix[$bestRow]] =
                    [$matrix[$bestRow], $matrix[$pivotRow]];
            }

            $pivot = $matrix[$pivotRow][$column];

            for ($j = 0; $j <= $numberOfVariables; $j++) {
                $matrix[$pivotRow][$j] /= $pivot;
            }

            for ($row = 0; $row < $numberOfRows; $row++) {
                if ($row === $pivotRow) {
                    continue;
                }

                $factor = $matrix[$row][$column];

                if (abs($factor) < self::EPSILON) {
                    continue;
                }

                for ($j = 0; $j <= $numberOfVariables; $j++) {
                    $matrix[$row][$j] -=
                        $factor * $matrix[$pivotRow][$j];
                }
            }

            $pivotColumns[$column] = $pivotRow;
            $pivotRow++;
        }

        foreach ($matrix as $row) {
            $allZero = true;

            for ($column = 0; $column < $numberOfVariables; $column++) {
                if (abs($row[$column]) >= self::EPSILON) {
                    $allZero = false;
                    break;
                }
            }

            if ($allZero && abs($row[$numberOfVariables]) >= self::EPSILON) {
                throw new RuntimeException("O sistema de equações não tem solução.");
            }
        }

        $targetColumn = $columnIndexes[$target];

        if (!isset($pivotColumns[$targetColumn])) {
            throw new RuntimeException("A coordenada de $target não pode ser determinada.");
        }

        $targetRow = $pivotColumns[$targetColumn];

        foreach (range(0, $numberOfVariables - 1) as $column) {
            if (isset($pivotColumns[$column])) {
                continue;
            }

            if (abs($matrix[$targetRow][$column]) >= self::EPSILON) {
                throw new RuntimeException("A coordenada de $target não é única.");
            }
        }

        return $matrix[$targetRow][$numberOfVariables];
    }

    private function formatCoordinate(float $value): string
    {
        $rounded = round($value);

        if (abs($value - $rounded) < self::EPSILON) {
            return (string) (int) $rounded;
        }

        return rtrim(rtrim(number_format($value, 10, '.', ''), '0'), '.');
    }

    private function getCoordinates(string $target): string
    {
        $this->parse();

        $variables = array_keys($this->names);

        $x = $this->solveLinear(
            $this->xEquations,
            $variables,
            $target
        );

        $y = $this->solveLinear(
            $this->yEquations,
            $variables,
            $target
        );

        return $this->formatCoordinate($x) . ',' . $this->formatCoordinate($y);
    }

    public function solvePart1(): string
    {
        return 'Part 1: ' . $this->getCoordinates('SHOVEL');
    }

    public function solvePart2(): string
    {
        return 'Part 2: ' . $this->getCoordinates('X');
    }
}

$solver = new Day07();

echo $solver->solvePart1() . PHP_EOL;
echo $solver->solvePart2() . PHP_EOL;
