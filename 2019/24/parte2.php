<?php

// Caminho hardcoded para o ficheiro de input
$inputFile = '24/input.txt';

// Função para evoluir o estado do grid com camadas 3D
function evolve3D(&$grid, $size) {
    $directions = [
        [-1, 0, 0], [1, 0, 0],  // Direções X (esquerda, direita)
        [0, -1, 0], [0, 1, 0],  // Direções Y (cima, baixo)
        [0, 0, -1], [0, 0, 1]   // Direções Z (para fora e para dentro)
    ];
    
    $newGrid = $grid;

    // Iterar sobre todas as camadas e posições no grid 3D
    for ($z = 0; $z < $size; $z++) {
        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {
                // Ignorar o centro do grid (2, 2, 2)
                if ($x == 2 && $y == 2) continue;

                // Contar os bugs ao redor
                $bugCount = 0;
                foreach ($directions as $direction) {
                    $nx = $x + $direction[0];
                    $ny = $y + $direction[1];
                    $nz = $z + $direction[2];

                    // Verificar se os índices estão dentro dos limites do grid
                    if ($nx >= 0 && $nx < $size && $ny >= 0 && $ny < $size && $nz >= 0 && $nz < $size) {
                        if ($grid[$nz][$ny][$nx] == '#') {
                            $bugCount++;
                        }
                    }
                }

                // Regras para evolução
                if ($grid[$z][$y][$x] == '#' && $bugCount != 1) {
                    $newGrid[$z][$y][$x] = '.';
                } elseif ($grid[$z][$y][$x] == '.' && ($bugCount == 1 || $bugCount == 2)) {
                    $newGrid[$z][$y][$x] = '#';
                }
            }
        }
    }

    // Atualizar o grid com a nova configuração
    $grid = $newGrid;
}

// Função para contar o número total de bugs no grid 3D
function countBugs3D($grid) {
    $bugCount = 0;
    foreach ($grid as $layer) {
        foreach ($layer as $row) {
            $bugCount += substr_count(implode('', $row), '#');  // Conta as células de bug
        }
    }
    return $bugCount;
}

// Função para resolver a Parte 2
function part2($input) {
    // Tamanho do grid 3D
    $size = 7;  // 7x7x7 (camadas 3D)
    $grid = array_fill(0, $size, array_fill(0, $size, array_fill(0, $size, '.'))); // Inicializa o grid com '.'

    // Preencher o grid 3D com os dados de entrada
    $inputGrid = array_map('str_split', explode("\n", trim($input)));
    for ($y = 0; $y < 5; $y++) {
        for ($x = 0; $x < 5; $x++) {
            $grid[3][$y+1][$x+1] = $inputGrid[$y][$x];  // Coloca o estado inicial na camada 3
        }
    }

    // Simula o processo por 200 passos
    for ($step = 0; $step < 200; $step++) {
        evolve3D($grid, $size);  // Evolui o grid
    }

    // Conta o número total de bugs após 200 passos
    echo "Parte 2: Número total de bugs após 200 passos: " . countBugs3D($grid) . "\n";
}

// --- Entrada e execução ---
$input = file_get_contents($inputFile);

// Executa a Parte 2
part2($input);

?>
