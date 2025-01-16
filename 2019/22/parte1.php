<?php

// Função para lidar com "deal into new stack"
function dealIntoNewStack($deck) {
    return array_reverse($deck);
}

// Função para lidar com "cut N"
function cutDeck($deck, $n) {
    $n = $n >= 0 ? $n : count($deck) + $n;
    return array_merge(array_slice($deck, $n), array_slice($deck, 0, $n));
}

// Função para lidar com "deal with increment N"
function dealWithIncrement($deck, $increment) {
    $newDeck = array_fill(0, count($deck), null);
    $position = 0;

    foreach ($deck as $card) {
        $newDeck[$position] = $card;
        $position = ($position + $increment) % count($deck);
    }

    return $newDeck;
}

// Função para processar todas as instruções e retornar o deck final
function shuffleDeck($deck, $instructions) {
    foreach ($instructions as $instruction) {
        if (strpos($instruction, "deal into new stack") !== false) {
            $deck = dealIntoNewStack($deck);
        } elseif (strpos($instruction, "cut") !== false) {
            $n = intval(substr($instruction, 4));
            $deck = cutDeck($deck, $n);
        } elseif (strpos($instruction, "deal with increment") !== false) {
            $increment = intval(substr($instruction, 20));
            $deck = dealWithIncrement($deck, $increment);
        }
    }

    return $deck;
}

// Função para calcular a posição de uma carta específica na Parte 1
function findCardPosition($deckSize, $instructions, $targetCard) {
    $deck = range(0, $deckSize - 1);
    $shuffledDeck = shuffleDeck($deck, $instructions);
    return array_search($targetCard, $shuffledDeck);
}

// Função para a Parte 2 usando álgebra modular
function modularShuffle($deckSize, $instructions, $shuffles, $targetPosition) {
    $incrementMultiplier = 1;
    $offsetDiff = 0;

    // Processar as instruções em ordem inversa
    foreach (array_reverse($instructions) as $instruction) {
        if (strpos($instruction, "deal into new stack") !== false) {
            $incrementMultiplier = (-$incrementMultiplier) % $deckSize;
            $offsetDiff = ($offsetDiff + $incrementMultiplier) % $deckSize;
        } elseif (strpos($instruction, "cut") !== false) {
            $n = intval(substr($instruction, 4));
            $offsetDiff = ($offsetDiff + $n * $incrementMultiplier) % $deckSize;
        } elseif (strpos($instruction, "deal with increment") !== false) {
            $increment = intval(substr($instruction, 20));
            $inv = modInverse($increment, $deckSize);
            $incrementMultiplier = ($incrementMultiplier * $inv) % $deckSize;
        }
    }

    // Calcular incremento e offset após todos os embaralhamentos
    $increment = modExp($incrementMultiplier, $shuffles, $deckSize);
    $offset = $offsetDiff * (1 - $increment) % $deckSize;
    $offset = ($offset * modInverse((1 - $incrementMultiplier) % $deckSize, $deckSize)) % $deckSize;

    return ($offset + $increment * $targetPosition) % $deckSize;
}


// Função para calcular o inverso modular
function modInverse($a, $m) {
    $m0 = $m;
    $x0 = 0;
    $x1 = 1;

    while ($a > 1) {
        $q = intdiv($a, $m);
        $t = $m;

        $m = $a % $m;
        $a = $t;
        $t = $x0;

        $x0 = $x1 - $q * $x0;
        $x1 = $t;
    }

    if ($x1 < 0) {
        $x1 += $m0;
    }

    return $x1;
}

// Função para calcular potência modular
function modExp($base, $exp, $mod) {
    $result = 1;
    while ($exp > 0) {
        if ($exp % 2 === 1) {
            $result = ($result * $base) % $mod;
        }
        $base = ($base * $base) % $mod;
        $exp = intdiv($exp, 2);
    }
    return $result;
}

// --- Entrada e execução ---
// Ler o arquivo de entrada
$inputFile = '22/input.txt';
$instructions = file($inputFile, FILE_IGNORE_NEW_LINES);

// Parte 1: Encontrar a posição de uma carta específica
$deckSize = 10007;
$targetCard = 2019;
$part1 = findCardPosition($deckSize, $instructions, $targetCard);
echo "Parte 1: A posição da carta $targetCard é $part1\n";

// Parte 2: Usar embaralhamento modular para posição inversa
$deckSize = 119315717514047;
$shuffles = 101741582076661;
$targetPosition = 2020;
$part2 = modularShuffle($deckSize, $instructions, $shuffles, $targetPosition);
echo $part2 . PHP_EOL;

