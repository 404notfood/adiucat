@php

$name = "Arc de Triumph";
$level = 7;
$step = 8;
$mark = 16;

$rows = 14;
$cols = 14;

$words = ['AJUNTAMENT', 'AVINGUDA', 'BARRI', 'BOTIGUES', 'CARRER', 'CINEMA', 'EDIFICI', 'ESGLÉSIA', 'ESTACIÓ', 'MERCAT', 'PASSEIG', 'PLAÇA', 'RAMBLA', 'ROTONDA', 'SEMÀFOR', 'TEATRE'];

$matrix = [
            ['Z', 'M', 'L', 'Z', 'M', 'Q', 'E', 'S', 'T', 'A', 'C', 'I', 'Ó', 'Y', ],
            ['E', 'E', 'M', 'G', 'A', 'A', 'S', 'E', 'M', 'À', 'F', 'O', 'R', 'Y', ],
            ['D', 'R', 'H', 'Y', 'N', 'R', 'R', 'Z', 'A', 'S', 'E', 'L', 'I', 'A', ],
            ['I', 'C', 'O', 'K', 'Z', 'H', 'R', 'Z', 'J', 'C', 'A', 'P', 'R', 'C', ],
            ['F', 'A', 'S', 'A', 'N', 'Z', 'P', 'E', 'A', 'H', 'V', 'X', 'O', 'T', ],
            ['I', 'T', 'R', 'A', 'M', 'B', 'L', 'A', 'R', 'T', 'I', 'T', 'T', 'W', ],
            ['C', 'B', 'P', 'L', 'A', 'Ç', 'A', 'T', 'S', 'R', 'N', 'E', 'O', 'B', ],
            ['I', 'V', 'E', 'S', 'G', 'L', 'É', 'S', 'I', 'A', 'G', 'A', 'N', 'O', ],
            ['Q', 'Z', 'A', 'D', 'B', 'H', 'I', 'R', 'X', 'Z', 'U', 'T', 'D', 'T', ],
            ['F', 'R', 'R', 'C', 'I', 'N', 'E', 'M', 'A', 'I', 'D', 'R', 'A', 'I', ],
            ['I', 'U', 'V', 'R', 'B', 'A', 'R', 'R', 'I', 'K', 'A', 'E', 'M', 'G', ],
            ['R', 'O', 'H', 'P', 'A', 'S', 'S', 'E', 'I', 'G', 'F', 'T', 'M', 'U', ],
            ['C', 'A', 'R', 'R', 'E', 'R', 'M', 'P', 'O', 'N', 'S', 'F', 'X', 'E', ],
            ['X', 'A', 'J', 'U', 'N', 'T', 'A', 'M', 'E', 'N', 'T', 'Q', 'A', 'S', ]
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
