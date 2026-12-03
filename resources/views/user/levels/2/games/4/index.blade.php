@php

$name = 'Menorca';
$level = 2;
$step = 4;
$mark = 8;

$rows = 14;
$cols = 14;

$words = ['PEIXOS','SORRA','CREMA','PARASOL','BARCA','BRONZEJAR','PLATJA','ONADES'];

$matrix = [
        ['G', 'D', 'L', 'W', 'T', 'T', 'N', 'J', 'P', 'E','I','X','O','S'],
        ['D', 'J', 'H', 'J', 'O', 'Y', 'R', 'W', 'L', 'W','J','F','C','E'],
        ['D', 'Y', 'X', 'D', 'S', 'O', 'R', 'R', 'A', 'I','Q','E','I','C'],
        ['F', 'X', 'V', 'O', 'Y', 'C', 'R', 'E', 'M', 'A','Q','D','L','U'],
        ['E', 'S', 'Q', 'V', 'B', 'V', 'C', 'W', 'F', 'G','F','Y','T','H'],
        ['A', 'D', 'P', 'A', 'R', 'A', 'S', 'O', 'L', 'Q','L','I','Z','E'],
        ['Y', 'H', 'G', 'W', 'B', 'D', 'W', 'D', 'F', 'O','Q','U','N','B'],
        ['J', 'X', 'O', 'B', 'A', 'R', 'C', 'A', 'C', 'E','T','J','O','P'],
        ['V', 'Z', 'B', 'G', 'Q', 'T', 'R', 'I', 'G', 'B','L','L','Q','E'],
        ['Q', 'R', 'N', 'B', 'R', 'O', 'N', 'Z', 'E', 'J','A','R','Y','A'],
        ['R', 'G', 'Q', 'A', 'P', 'L', 'A', 'T', 'J', 'A','D','J','Q','R'],
        ['Q', 'C', 'X', 'G', 'I', 'V', 'N', 'D', 'F', 'L','C','Z','C','B'],
        ['U', 'G', 'S', 'F', 'Q', 'O', 'N', 'W', 'D', 'N','A','P','Y','X'],
        ['W', 'M', 'W', 'M', 'X', 'L', 'G', 'O', 'N', 'A','D','E','S','U']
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
