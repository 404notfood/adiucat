@php

$name = 'Amfiteatre';
$level = 4;
$step = 3;
$mark = 7;

$rows = 14;
$cols = 14;

$words = ['EDIFICI', 'TORRE', 'AJUNTAMENT', 'MUSEU', 'RUINES', 'ESGLESIA', 'CASTELL'];

$matrix = [
            ['P', 'X', 'I', 'E', 'B', 'Y', 'Y', 'O', 'K', 'X', 'F', 'W', 'A', 'O'],
            ['Z', 'L', 'A', 'J', 'U', 'N', 'T', 'A', 'M', 'E', 'N', 'T', 'U', 'K'],
            ['D', 'S', 'A', 'G', 'H', 'Y', 'N', 'A', 'R', 'U', 'I', 'N', 'E', 'S'],
            ['D', 'U', 'H', 'R', 'T', 'C', 'A', 'S', 'T', 'E', 'L', 'L', 'N', 'R'],
            ['L', 'J', 'S', 'H', 'W', 'U', 'P', 'W', 'Z', 'M', 'Z', 'B', 'H', 'E'],
            ['K', 'D', 'N', 'K', 'D', 'B', 'V', 'I', 'Y', 'H', 'J', 'H', 'X', 'M'],
            ['O', 'P', 'A', 'Q', 'W', 'N', 'Y', 'K', 'P', 'T', 'Q', 'N', 'D', 'R'],
            ['Y', 'B', 'I', 'O', 'K', 'V', 'F', 'X', 'A', 'A', 'U', 'X', 'D', 'N'],
            ['H', 'L', 'B', 'A', 'S', 'C', 'E', 'D', 'I', 'F', 'I', 'C', 'I', 'K'],
            ['F', 'D', 'H', 'A', 'M', 'F', 'I', 'T', 'E', 'A', 'T', 'R', 'E', 'F'],
            ['I', 'T', 'O', 'R', 'R', 'E', 'E', 'J', 'A', 'F', 'M', 'W', 'A', 'U'],
            ['S', 'N', 'K', 'X', 'Q', 'B', 'J', 'Z', 'P', 'Q', 'B', 'J', 'X', 'L'],
            ['A', 'M', 'D', 'J', 'N', 'A', 'M', 'U', 'S', 'E', 'U', 'B', 'H', 'S'],
            ['I', 'E', 'S', 'G', 'L', 'E', 'S', 'I', 'A', 'R', 'X', 'Z', 'Y', 'A']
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

