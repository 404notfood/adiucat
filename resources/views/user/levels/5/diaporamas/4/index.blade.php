@php

$level = 5;
$index = 4;
$name = 'LA FREQÜÈNCIA';

$exercices = [
    '1' => [
        'image' => 'A VEGADES.jpg',
        'texts' => ['A VEGADES MENGI XICOLATA'],
        'sounds' => ['A VEGADES.wav'],
    ],
    '2' => [
        'image' => 'DE COPS.jpg',
        'texts' => ['DE COPS FAIG TARD A LA FEINA'],
        'sounds' => ['DE COPS.wav'],
    ],
    '3' => [
        'image' => 'DORM SOVINT.jpg',
        'texts' => ['EL GAT DORM SOVINT'],
        'sounds' => ['DORM SOVINT.wav'],
    ],
    '4' => [
        'image' => 'GENERALMENT.jpg',
        'texts' => ['GENERALMENT EM DESPERTO A LES 7'],
        'sounds' => ['GENERALMENT.wav'],
    ],
    '5' => [
        'image' => 'MAI CAMINAR.jpg',
        'texts' => ['AQUEST NIN NO VOL PAS MAI CAMINAR'],
        'sounds' => ['MAI CAMINAR.wav'],
    ],
    '6' => [
        'image' => 'NORMALMENT.jpg',
        'texts' => ['NORMALMENT EL TREN ARRIBA A L’HORA'],
        'sounds' => ['NORMALMENT.wav'],
    ],
    '7' => [
        'image' => 'PLOU MAI.jpg',
        'texts' => ['AQUÍ NO PLOU MAI'],
        'sounds' => ['PLOU MAI.wav'],
    ],
    '8' => [
        'image' => 'RAJA SEMPRE.jpg',
        'texts' => ['AQUÍ L’AIGUA RAJA SEMPRE'],
        'sounds' => ['RAJA SEMPRE.wav'],
    ],
    '9' => [
        'image' => 'SEMPRE GANA.jpg',
        'texts' => ['A MIGDIA SEMPRE TINC GANA'],
        'sounds' => ['SEMPRE GANA.wav'],
    ],
    '10' => [
        'image' => 'SOVINT.jpg',
        'texts' => ['AL ROSSELLÓ EL VENT BUFA SOVINT'],
        'sounds' => ['SOVINT.wav'],
    ],
];

@endphp

@extends('layouts.diaporama-audio', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name])
