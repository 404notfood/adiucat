@php

$level = 5;
$index = 4;
$name = 'Plaça dels Pagesos';

$exercices = [
    '1' => [
        'audio' => '05D01.wav',
        'images' => ['01-BUS TIQUET.jpg', '01-FORNERA.jpg'],
        'answer' => 1,
    ],
    '2' => [
        'audio' => '05D02.wav',
        'images' => ['02-FARMACEUTICA.jpg', '02-LLAMINADURES.jpg'],
        'answer' => 0,
    ],
    '3' => [
        'audio' => '05D03.wav',
        'images' => ['03-CAIXER.jpg', '03-TIQUET METRO.jpg'],
        'answer' => 1,
    ],
    '4' => [
        'audio' => '05D04.wav',
        'images' => ['04-AUDIO GUIA.jpg', '04-BRUIXOLA.jpg'],
        'answer' => 0,
    ],
    '5' => [
        'audio' => '05D05.wav',
        'images' => ['05-BOTIGA VESTITS.jpg', '05-TALL CARNISSER.jpg'],
        'answer' => 0,
    ],
    '6' => [
        'audio' => '05D06.wav',
        'images' => ['06-MONEDER.jpg', '06-PAGAR MOBIL.jpg'],
        'answer' => 1,
    ],
    '7' => [
        'audio' => '05D07.wav',
        'images' => ['07-TAULA PER 2.jpg', '07-TAULA PER 4.jpg'],
        'answer' => 1,
    ],
    '8' => [
        'audio' => '05D08.wav',
        'images' => ['08-BOTIGA VESTITS.jpg', '08-PAGAR MOBIL.jpg'],
        'answer' => 0,
    ],
    '9' => [
        'audio' => '05D09.wav',
        'images' => ['09-MONEDES MA.jpg', '09-TARGETA.jpg'],
        'answer' => 0,
    ],
    '10' => [
        'audio' => '05D10.wav',
        'images' => ['10-PAGAR MOBIL.jpg', '10-CODI TARGETA.jpg'],
        'answer' => 1,
    ],
];

@endphp

@extends('layouts.exercice-qcm-son-image', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
