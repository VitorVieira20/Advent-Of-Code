<?php

$filePath = "12/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$connections = [];

foreach ($lines as $line) {
    [$left, $right] = explode(' <-> ', $line);
    if (strlen($right) > 1) {
        $connections[$left] = explode(', ', $right);
    } else {
        $connections[$left] = $right;
    }
}

$groups = 0;
$visited = [];

foreach ($connections as $index => $value) {

    if (!in_array($index, $visited)) {
        $target = $index;
        $doors = [$target];

        while (true) {
            $begin = $doors;

            foreach ($doors as $door) {
                foreach ($connections as $id => $conn) {
                    if (is_array($conn) && in_array($door, $conn) && !in_array($id, $doors)) {
                        $doors[] = $id;
                        $visited[] = $id;
                        break;
                    }

                    if (!is_array($conn) && (int)$conn === $door && !in_array($id, $doors)) {
                        $doors[] = $id;
                        $visited[] = $id;
                        break;
                    }
                }
            }

            if ($begin === $doors) {
                break;
            }
        }

        $groups++;
    }
}

echo $groups . PHP_EOL;
