@php

$name = 'Porta de la Mar';
$level = 3;
$step = 4;
$mark = 14;

$rows = 14;
$cols = 14;

$words = ['ARTISTA', 'DESCOMPTE', 'ESCULTURA', 'GUIA', 'OBRA', 'QUADRE', 'DEPARTAMENT', 'ENTRADA', 'ESTÀTUA', 'GUIXETA', 'PINTOR', 'SALA'];

$matrix = [
            ['V', 'A', 'S', 'O', 'H', 'U', 'Q', 'G', 'L', 'N', 'P', 'S', 'V', 'F'],
            ['E', 'S', 'T', 'À', 'T', 'U', 'A', 'U', 'B', 'U', 'O', 'W', 'Q', 'B'],
            ['J', 'P', 'K', 'T', 'R', 'R', 'G', 'Z', 'F', 'Q', 'N', 'O', 'L', 'K'],
            ['R', 'E', 'F', 'X', 'F', 'H', 'U', 'I', 'G', 'U', 'I', 'A', 'Z', 'M'],
            ['U', 'U', 'I', 'V', 'A', 'W', 'V', 'N', 'X', 'A', 'S', 'I', 'N', 'X'],
            ['Z', 'C', 'R', 'O', 'B', 'R', 'A', 'G', 'U', 'I', 'X', 'E', 'T', 'A'],
            ['S', 'H', 'L', 'B', 'M', 'M', 'M', 'Q', 'X', 'H', 'E', 'S', 'D', 'L'],
            ['S', 'A', 'V', 'W', 'C', 'S', 'P', 'I', 'N', 'T', 'O', 'R', 'D', 'W'],
            ['W', 'Y', 'S', 'U', 'E', 'N', 'T', 'R', 'A', 'D', 'A', 'M', 'R', 'O'],
            ['G', 'L', 'G', 'E', 'S', 'C', 'U', 'L', 'T', 'U', 'R', 'A', 'C', 'X'],
            ['D', 'E', 'P', 'A', 'R', 'T', 'A', 'M', 'E', 'N', 'T', 'G', 'P', 'V'],
            ['J', 'D', 'A', 'R', 'T', 'I', 'S', 'T', 'A', 'F', 'J', 'Z', 'K', 'Y'],
            ['R', 'D', 'E', 'S', 'C', 'O', 'M', 'P', 'T', 'E', 'S', 'T', 'V', 'J'],
            ['Q', 'U', 'A', 'D', 'R', 'E', 'O', 'E', 'F', 'S', 'A', 'L', 'A', 'A']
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

