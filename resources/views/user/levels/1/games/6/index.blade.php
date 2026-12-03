@php

$name = 'Girona';
$level = 1;
$step = 6;
$mark = 8;

$rows = 11;
$cols = 11;

$words = ['ARRIBADA', 'BITLLET', 'EQUIPATGE', 'TERMINAL', 'AVIONS', 'EMBARCAMENT', 'SORTIDA', 'VOL'];

$matrix = [
    ['W', 'X', 'T', 'E', 'R', 'M', 'I', 'N', 'A', 'L', 'O'],
    ['M', 'B', 'M', 'R', 'O', 'B', 'G', 'E', 'N', 'H', 'P'],
    ['O', 'J', 'B', 'Z', 'G', 'O', 'R', 'M', 'X', 'I', 'Z'],
    ['U', 'X', 'C', 'A', 'R', 'R', 'I', 'B', 'A', 'D', 'A'],
    ['E', 'M', 'B', 'A', 'R', 'C', 'A', 'M', 'E', 'N', 'T'],
    ['B', 'I', 'T', 'L', 'L', 'E', 'T', 'X', 'C', 'D', 'J'],
    ['T', 'Q', 'O', 'Q', 'U', 'F', 'V', 'O', 'L', 'J', 'J'],
    ['E', 'Q', 'U', 'I', 'P', 'A', 'T', 'G', 'E', 'B', 'Q'],
    ['P', 'V', 'J', 'Q', 'F', 'G', 'L', 'B', 'W', 'N', 'D'],
    ['A', 'A', 'V', 'I', 'O', 'N', 'S', 'A', 'X', 'A', 'G'],
    ['S', 'O', 'R', 'T', 'I', 'D', 'A', 'X', 'Q', 'X', 'D']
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
