@php

$name = "Centre d'Art La Panera";
$level = 5;
$step = 2;
$mark = 8;

$rows = 14;
$cols = 14;

$words = ['RAMAT', 'TRACTOR', 'PAGES', 'CEREALS', 'OVELLES', 'FORMATGE', 'CULTIVAR', 'CAMP'];

$matrix = [
            ['R', 'A', 'M', 'A', 'T', 'D', 'E', 'T', 'R', 'A', 'C', 'T', 'O', 'R'],
            ['Y', 'O', 'D', 'J', 'I', 'I', 'P', 'A', 'G', 'E', 'S', 'Z', 'V', 'F'],
            ['I', 'C', 'C', 'E', 'R', 'E', 'A', 'L', 'S', 'P', 'Q', 'A', 'K', 'G'],
            ['Q', 'Y', 'X', 'I', 'N', 'N', 'G', 'E', 'Y', 'K', 'E', 'M', 'L', 'N'],
            ['H', 'U', 'F', 'O', 'V', 'E', 'L', 'L', 'E', 'S', 'U', 'D', 'R', 'G'],
            ['H', 'M', 'X', 'P', 'C', 'M', 'F', 'V', 'H', 'H', 'R', 'D', 'M', 'O'],
            ['A', 'V', 'S', 'U', 'D', 'C', 'C', 'Y', 'R', 'Y', 'F', 'W', 'G', 'J'],
            ['Z', 'Y', 'Q', 'L', 'N', 'N', 'C', 'E', 'I', 'N', 'F', 'W', 'G', 'P'],
            ['T', 'D', 'Q', 'J', 'Z', 'W', 'A', 'X', 'V', 'Z', 'A', 'V', 'Z', 'N'],
            ['S', 'G', 'L', 'L', 'F', 'O', 'R', 'M', 'A', 'T', 'G', 'E', 'O', 'V'],
            ['I', 'J', 'X', 'R', 'S', 'C', 'U', 'L', 'T', 'I', 'V', 'A', 'R', 'L'],
            ['Y', 'E', 'D', 'N', 'L', 'V', 'C', 'G', 'T', 'R', 'W', 'C', 'L', 'J'],
            ['P', 'E', 'B', 'J', 'T', 'P', 'S', 'Q', 'H', 'C', 'S', 'Y', 'M', 'M'],
            ['H', 'C', 'A', 'M', 'P', 'Q', 'U', 'T', 'X', 'A', 'P', 'V', 'N', 'R']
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
