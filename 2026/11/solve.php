
<?php

class Day11
{
    private string $input = __DIR__ . '/input.txt';

    private array $instructions = [];

    private function parse(): void
    {
        $content = file_get_contents($this->input);

        $pattern = '/^acc\s*=\s*(?:(?<left>acc)\s*(?<operator>[+-])\s*(?<right>-?\d+)|(?<reverse_left>-?\d+)\s*(?<reverse_operator>-)\s*(?<reverse_right>acc))(?:\s+if\s+acc\s*(?<condition><|>)\s*(?<condition_value>-?\d+))?$/';

        foreach (preg_split('/\R/', trim($content)) as $line) {
            $line = trim($line);

            if ($line === '') {
                continue;
            }

            preg_match($pattern, $line, $m, PREG_UNMATCHED_AS_NULL);

            $isReverse = $m['reverse_left'] !== null;

            $this->instructions[] = [
                'operator' => $isReverse
                    ? $m['reverse_operator']
                    : $m['operator'],

                'left' => $isReverse
                    ? (int) $m['reverse_left']
                    : $m['left'],

                'right' => $isReverse
                    ? $m['reverse_right']
                    : (int) $m['right'],

                'condition' => $m['condition'],

                'condition_value' => $m['condition_value'] !== null
                    ? (int) $m['condition_value']
                    : null,
            ];
        }
    }

    private function performInstruction(int $acc, array $instruction): array {
        [
            'operator' => $operator,
            'left' => $left,
            'right' => $right,
            'condition' => $condition,
            'condition_value' => $conditionValue
        ] = $instruction;

        if (!$condition || ($condition === '<' && $acc < $conditionValue) || ($condition === '>' && $acc > $conditionValue)) {
            if ($left === 'acc') {
                if ($operator === '+') {
                    return ['performed' => true, 'value' => $acc + $right];
                }

                return ['performed' => true, 'value' => $acc - $right];
            }

            if ($operator === '+') {
                return ['performed' => true, 'value' => $left + $acc];
            }

            return ['performed' => true, 'value' => $left - $acc];
        }

        return ['performed' => false, 'value' => null];
    }

    private function intersect(array $a, array $b): ?array
    {
        $min = max($a[0], $b[0]);
        $max = min($a[1], $b[1]);

        return $min <= $max ? [$min, $max] : null;
    }

    private function normalize(array $intervals): array
    {
        if (empty($intervals)) {
            return [];
        }

        usort($intervals, fn($a, $b) => $a[0] <=> $b[0]);

        $result = [];

        foreach ($intervals as $interval) {
            if (empty($result)) {
                $result[] = $interval;
                continue;
            }

            $last = count($result) - 1;

            if ($interval[0] <= $result[$last][1] + 1) {
                $result[$last][1] = max(
                    $result[$last][1],
                    $interval[1]
                );
            } else {
                $result[] = $interval;
            }
        }

        return $result;
    }

    private function reverseInstruction(array $intervals, array $instruction): array {
        [
            'operator' => $operator,
            'left' => $left,
            'right' => $right,
            'condition' => $condition,
            'condition_value' => $conditionValue
        ] = $instruction;

        $inverse = [];

        foreach ($intervals as [$min, $max]) {
            if ($left === 'acc') {
                if ($operator === '+') {
                    $inverse[] = [
                        $min - $right,
                        $max - $right
                    ];
                } else {
                    $inverse[] = [
                        $min + $right,
                        $max + $right
                    ];
                }
            } else {
                $inverse[] = [
                    $left - $max,
                    $left - $min
                ];
            }
        }

        if ($condition === null) {
            return $this->normalize($inverse);
        }

        if ($condition === '<') {
            $valid = [PHP_INT_MIN,  $conditionValue - 1];

            $invalid = [$conditionValue, PHP_INT_MAX];
        } else {
            $valid = [$conditionValue + 1, PHP_INT_MAX];

            $invalid = [PHP_INT_MIN, $conditionValue];
        }

        $result = [];

        foreach ($inverse as $interval) {
            $intersection = $this->intersect(
                $interval,
                $valid
            );

            if ($intersection !== null) {
                $result[] = $intersection;
            }
        }

        foreach ($intervals as $interval) {
            $intersection = $this->intersect(
                $interval,
                $invalid
            );

            if ($intersection !== null) {
                $result[] = $intersection;
            }
        }

        return $this->normalize($result);
    }

    public function solvePart1(): string
    {
        $this->parse();

        $acc = 2026;

        foreach ($this->instructions as $instruction) {
            $result = $this->performInstruction(
                $acc,
                $instruction
            );

            if ($result['performed']) {
                $acc = $result['value'];
            }
        }

        return 'Part 1: ' . $acc . PHP_EOL;
    }

    public function solvePart2(): string
    {
        $intervals = [[2026, 2026]];

        foreach (array_reverse($this->instructions) as $instruction) {
            $intervals = $this->reverseInstruction(
                $intervals,
                $instruction
            );
        }

        $count = 0;

        foreach ($intervals as [$min, $max]) {
            $count += $max - $min + 1;
        }

        return 'Part 2: ' . $count . PHP_EOL;
    }
}

$solver = new Day11();

echo $solver->solvePart1();
echo $solver->solvePart2();