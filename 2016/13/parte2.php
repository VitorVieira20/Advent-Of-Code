<?php

$salt = 1352;
$targetX = 31;
$targetY = 39;

function isValidSpace($x, $y, $salt)
{
    if ($x < 0 || $y < 0) {
        return false;
    }
    $num = $x * $x + 3 * $x + 2 * $x * $y + $y + $y * $y + $salt;
    $binary = decbin($num);
    $numOnes = substr_count($binary, '1');
    return $numOnes % 2 === 0;
}

$queue = [[1, 1, 0]];
$visited = ["1,1" => true];
$visitedIn50Steps = ["1,1" => true];

while (!empty($queue)) {
    [$x, $y, $t] = array_shift($queue);

    if ($x === $targetX && $y === $targetY) {
        break;
    }

    foreach ([[-1, 0], [1, 0], [0, 1], [0, -1]] as [$dx, $dy]) {
        $nx = $x + $dx;
        $ny = $y + $dy;

        if (isset($visited["$nx,$ny"])) {
            continue;
        }

        if (isValidSpace($nx, $ny, $salt)) {
            $queue[] = [$nx, $ny, $t + 1];
            $visited["$nx,$ny"] = true;

            if ($t + 1 <= 50) {
                $visitedIn50Steps["$nx,$ny"] = true;
            }
        }
    }
}


echo count($visitedIn50Steps) . PHP_EOL;