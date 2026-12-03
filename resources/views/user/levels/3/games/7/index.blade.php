@php

$level = 3;
$index = 7;

$name = 'Estació Renfe';

$exercices = [
    '1' => [
        'audio' => '01.wav',
        'questions' => ['Surt a les 7h', 'Surt a les 7h30'],
        'answer' => 0,
    ],
    '2' => [
        'audio' => '02.wav',
        'questions' => ['Trigarem 2 hores', 'Trigarem 10 hores'],
        'answer' => 0,
    ],
    '3' => [
        'audio' => '03.wav',
        'questions' => ['Arribarà a 15h30', 'Arribarà a 16h30'],
        'answer' => 0,
    ],
    '4' => [
        'audio' => '04.wav',
        'questions' => ['Quedem a 5h45', 'Quedem a 7h45'],
        'answer' => 1,
    ],
    '5' => [
        'audio' => '05.wav',
        'questions' => ['Sonarà a 5h30', 'Sonarà a 7h30'],
        'answer' => 0,
    ],
    '6' => [
        'audio' => '06.wav',
        'questions' => ['Obre a 21h15', 'Obre a 8h30'],
        'answer' => 1,
    ],
    '7' => [
        'audio' => '07.wav',
        'questions' => ['Són 14h15', 'Són 14h25'],
        'answer' => 1,
    ],
    '8' => [
        'audio' => '08.wav',
        'questions' => ['19h15', '20h20'],
        'answer' => 1,
    ],
    '9' => [
        'audio' => '09.wav',
        'questions' => ['Tanquen a 22h30', 'Tanquen a 23h30'],
        'answer' => 0,
    ],
    '10' => [
        'audio' => '10.wav',
        'questions' => ['Obren a 8h', 'Obren a 20h'],
        'answer' => 0,
    ],
    '11' => [
        'audio' => '11.wav',
        'questions' => ['Ens veiem a 9h15', 'Ens veiem  a 20h15'],
        'answer' => 1,
    ],
    '12' => [
        'audio' => '12.wav',
        'questions' => ['Surt a 16h57', 'Surt a 15h57	'],
        'answer' => 0,
    ],
    '13' => [
        'audio' => '13.wav',
        'questions' => ['Comença a 16h30', 'Comença a 16h50'],
        'answer' => 0,
    ],
    '14' => [
        'audio' => '14.wav',
        'questions' => ['S’ha despertat a les 3h', 'S’ha despertat a les 15h'],
        'answer' => 0,
    ],
];

@endphp

@extends('layouts.exercice-qcm-son-texte', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
