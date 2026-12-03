@php

$level = 1;
$index = 5;

$name = 'Figueres';

$exercices = [
    '1' => [
        'audio' => '01.wav',
        'questions' => ['Amari', 'Aranja', 'Aranya'],
        'answer' => 2,
    ],
    '2' => [
        'audio' => '02.wav',
        'questions' => ['Bata', 'Vaga', 'Vaca'],
        'answer' => 2,
    ],
    '3' => [
        'audio' => '03.wav',
        'questions' => ['Boca', 'Bota', 'Bona'],
        'answer' => 0,
    ],
    '4' => [
        'audio' => '04.wav',
        'questions' => ['Novela', 'Novella', 'Novel·la '],
        'answer' => 2,
    ],
    '5' => [
        'audio' => '05.wav',
        'questions' => ['Dard', 'Tard', 'Sard'],
        'answer' => 1,
    ],
    '6' => [
        'audio' => '06.wav',
        'questions' => ['Raig', 'Vaig', 'Maig'],
        'answer' => 2,
    ],
    '7' => [
        'audio' => '07.wav',
        'questions' => ['Flaix', 'Biaix', 'Baix'],
        'answer' => 2,
    ],
];

@endphp

@extends('layouts.exercice-qcm-son-texte',array('exercices' => $exercices, 'level' => $level, 'index' => $index,
'name' => $name, 'step' => $index))
