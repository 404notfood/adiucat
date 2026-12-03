@php

$level = 6;
$index = 9;
$name = 'Ripoll';

$exercices = [
    '1' => [
        'answers' => ['puig', 'pujol', 'pujada', 'pujolista'],
        'answer' => 3,
    ],
    '2' => [
        'answers' => ['riu', 'llac', 'estany', 'refugi'],
        'answer' => 3,
    ],
    '3' => [
        'answers' => ['llac', 'orri', 'cabana', 'refugi'],
        'answer' => 0,
    ],
    '4' => [
        'answers' => ['abelles', 'ovelles', 'mosquit', 'espiadimonis'],
        'answer' => 1,
    ],
    '5' => [
        'answers' => ['mediambient', 'sostenible', 'ecologia', 'sostenidors'],
        'answer' => 3,
    ],
    '6' => [
        'answers' => ['mapa', 'brúixola', 'motxilla', 'telescopi'],
        'answer' => 3,
    ],
    '7' => [
        'answers' => ['torre', 'capella', 'capellà', 'oratori'],
        'answer' => 2,
    ],
    '8' => [
        'answers' => ['prismàtics', 'motxilla', 'bessones', 'aigua'],
        'answer' => 2,
    ],
    '9' => [
        'answers' => ['sorra', 'platja', 'onades', 'vaques'],
        'answer' => 3,
    ],
    '10' => [
        'answers' => ['camí', 'senderol', 'drecera', 'guia'],
        'answer' => 3,
    ],
    '11' => [
        'answers' => ['bardissa', 'fonoll', 'romaní', 'farigola'],
        'answer' => 0,
    ],
    '12' => [
        'answers' => ['bosc', 'llenya', 'fusta', 'llac'],
        'answer' => 3,
    ],
    '13' => [
        'answers' => ['bolets', 'bosc', 'senglar', 'oceà'],
        'answer' => 3,
    ],
    '14' => [
        'answers' => ['pi negre', 'rascassa', 'alzina', 'bedoll'],
        'answer' => 1,
    ],
    '15' => [
        'answers' => ['roure', 'alzina surera', 'castanyer', 'senglar'],
        'answer' => 3,
    ],
    '16' => [
        'answers' => ['raïm', 'vinya', 'gallina', 'xirment'],
        'answer' => 2,
    ],
];

@endphp

@extends('layouts.exercice-qcm-intrus',array('exercices' => $exercices, 'level' => $level, 'index' => $index, 'name'
=>$name, 'step' => $index))
