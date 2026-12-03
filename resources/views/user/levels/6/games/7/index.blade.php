@php

$name = "Centre d'Art La Panera";
$level = 6;
$step = 7;
$mark = 8;

$rows = 14;
$cols = 14;

$words = ['BRUIXOLA', 'EXCURSIO', 'MOTXILLA', 'PRISMATICS', 'CANTIMPLORA', 'MAPA', 'MUNTANYA', 'SABATES'];

$matrix = [
            ['M', 'U', 'C', 'Y', 'D', 'H', 'Z', 'G', 'A', 'X', 'J', 'J', 'E', 'O'],
            ['R', 'W', 'M', 'A', 'P', 'A', 'I', 'B', 'H', 'P', 'M', 'F', 'P', 'N'],
            ['H', 'I', 'Q', 'K', 'O', 'G', 'J', 'M', 'A', 'Z', 'S', 'K', 'M', 'B'],
            ['C', 'C', 'I', 'X', 'W', 'H', 'M', 'U', 'N', 'T', 'A', 'N', 'Y', 'A'],
            ['K', 'I', 'U', 'C', 'A', 'N', 'T', 'I', 'M', 'P', 'L', 'O', 'R', 'A'],
            ['M', 'T', 'E', 'A', 'O', 'U', 'T', 'Z', 'S', 'Y', 'C', 'O', 'O', 'P'],
            ['P', 'X', 'X', 'D', 'A', 'Z', 'H', 'S', 'T', 'Y', 'U', 'B', 'R', 'I'],
            ['B', 'P', 'R', 'I', 'S', 'M', 'A', 'T', 'I', 'C', 'S', 'N', 'E', 'U'],
            ['F', 'M', 'O', 'T', 'X', 'I', 'L', 'L', 'A', 'Y', 'U', 'W', 'X', 'M'],
            ['X', 'N', 'T', 'E', 'X', 'V', 'Y', 'W', 'P', 'N', 'B', 'Y', 'U', 'N'],
            ['B', 'R', 'U', 'I', 'X', 'O', 'L', 'A', 'P', 'J', 'D', 'L', 'W', 'V'],
            ['E', 'I', 'E', 'X', 'O', 'M', 'B', 'D', 'A', 'M', 'B', 'E', 'V', 'F'],
            ['N', 'X', 'N', 'C', 'E', 'X', 'C', 'U', 'R', 'S', 'I', 'O', 'W', 'M'],
            ['F', 'U', 'S', 'A', 'B', 'A', 'T', 'E', 'S', 'O', 'L', 'T', 'I', 'F']
        ];

@endphp

@extends(
    'layouts.sopa_lettres',
    array(
        'name' => $name,
        'level' => $level,
        'step' => $step,
        'mark' => $mark,
        'rows' => $rows,
        'cols' => $cols,
        'words' => $words,
        'matrix' => $matrix
    )
)
