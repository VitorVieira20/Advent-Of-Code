<?php

class Day05
{
    private string $input = __DIR__ . '/input.txt';

    private array $instructions = [];

    private function getCombinations(array $array, int $maxSize): array
    {
        $result = [];

        for ($size = 1; $size <= $maxSize; $size++) {
            $this->generateSequences($array, $size, [], $result);
        }

        return $result;
    }

    private function generateSequences(array $array, int $size, array $current, array &$result): void
    {
        if (count($current) === $size) {
            $result[] = $current;
	    return;
        }

        foreach ($array as $element) {
	    $this->generateSequences($array, $size, [...$current, $element], $result);
        }
    }

    private function executeInstruction(int $value, string $instruction, bool $enforceLimit = false): int {
        $regex = '/^\[(?:(?<append>\d+)|\*(?<multiply>\d+)|\/(?<divide>\d+)|(?<from>\d+)->(?<to>\d+)|(?<oct>oct)|(?<bksp>bksp))\]$/';

        if (!preg_match($regex, $instruction, $matches)) {
            throw new InvalidArgumentException("Invalid instruction: $instruction");
        }

        $newValue = $value;

        if (($matches['append'] ?? '') !== '') {
            $newValue = $value === 0
                ? (int) $matches['append']
                : (int) ($value . $matches['append']);
        } elseif (($matches['multiply'] ?? '') !== '') {
            $newValue = $value * (int) $matches['multiply'];
        } elseif (($matches['divide'] ?? '') !== '') {
            $newValue = intdiv($value, (int) $matches['divide']);
        } elseif (($matches['from'] ?? '') !== '' && ($matches['to'] ?? '') !== '') {
            $newValue = (int) str_replace(
                $matches['from'],
                $matches['to'],
                (string) $value
            );
        } elseif (($matches['oct'] ?? '') !== '') {
            $newValue = (int) decoct($value);
        } elseif (($matches['bksp'] ?? '') !== '') {
            $newValue = (int) substr((string) $value, 0, -1);
        }

        if ($enforceLimit && $newValue > 9999) {
            return $value;
        }

        return $newValue;
    }


    public function solvePart1(): string
    {
        $line = file($this->input, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES)[0];

	$buttons = explode(" ", $line);

	$this->instructions = $this->getCombinations($buttons, 3);

        $total = 0;

	$unique = [];

	foreach ($this->instructions as $combination) {
            $value = 0;

            foreach ($combination as $instruction) {
                $value = $this->executeInstruction($value, $instruction);
	    }

	    if (!isset($unique[$value])){
		$total += $value;
		$unique[$value] = true;
	    }
        }

        return "Part 1: $total";
    }


    public function solvePart2(): string
    {
        $line = file($this->input,FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES)[0];

        $buttons = preg_split('/\s+/', trim($line));

        $visited = [0 => true];

        $queue = new SplQueue();
        $queue->enqueue(0);

        $total = 0;

        while (!$queue->isEmpty()) {
            $value = $queue->dequeue();

            $total += $value;

            foreach ($buttons as $button) {
                $newValue = $this->executeInstruction($value, $button, true);

                if (!isset($visited[$newValue])) {
                    $visited[$newValue] = true;
                    $queue->enqueue($newValue);
                }
            }
        }

        return "Part 2: $total";
    }

}

$solver = new Day05();

echo $solver->solvePart1() . PHP_EOL;
echo $solver->solvePart2() . PHP_EOL;

