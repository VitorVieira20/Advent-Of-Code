<?php

$filePath = "21/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$list = [];
$allIngredients = [];

foreach ($lines as $line) {
    preg_match('/^([\w\s]+) \(contains ([\w\s,]+)\)$/', $line, $matches);

    $ingredients = explode(' ', $matches[1]);
    $allIngredients = array_merge($allIngredients, $ingredients);

    $allergens = explode(', ', $matches[2]);
    $list[] = [$ingredients, $allergens];
}

$possibleAllergens = [];
$confirmedAllergens = [];

foreach ($list as [$ingredients, $allergens]) {
    foreach ($allergens as $allergen) {
        if (!isset($possibleAllergens[$allergen])) {
            $possibleAllergens[$allergen] = $ingredients;
        } else {
            $possibleAllergens[$allergen] = array_values(array_intersect($possibleAllergens[$allergen], $ingredients));
        }
    }
}

while (!empty($possibleAllergens)) {
    resolveAllergens($possibleAllergens, $confirmedAllergens);
}

echo countSafeIngredients($allIngredients, $confirmedAllergens) . PHP_EOL;


function resolveAllergens(&$possibleAllergens, &$confirmedAllergens)
{
    foreach ($possibleAllergens as $allergen => $ingredients) {
        if (count($ingredients) === 1) {
            $confirmedAllergens[$allergen] = $ingredients[0];
            unset($possibleAllergens[$allergen]);
        }
    }

    $confirmedIngredients = array_values($confirmedAllergens);
    foreach ($possibleAllergens as $allergen => &$ingredients) {
        $ingredients = array_values(array_diff($ingredients, $confirmedIngredients));
    }
}


function countSafeIngredients($allIngredients, $confirmedAllergens)
{
    $safeCount = 0;
    $confirmedIngredients = array_values($confirmedAllergens);

    foreach ($allIngredients as $ingredient) {
        if (!in_array($ingredient, $confirmedIngredients, true)) {
            $safeCount++;
        }
    }

    return $safeCount;
}
