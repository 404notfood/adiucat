@php
$level = 1;
$index = 3;
$name = 'METEO';

$exercices = [
    '1' => [
        'image' => 'ELS_NUVOLS.jpg',
        'texts' => [0 => 'ELS NÚVOLS'],
        'sounds' => [0 => 'ELS_NUVOLS.wav'],
    ],
    '2' => [
        'image' => 'EL_VENT.jpg',
        'texts' => [0 => 'EL VENT'],
        'sounds' => [0 => 'EL_VENT.wav'],
    ],
    '3' => [
        'image' => 'LA_PLUJA.jpg',
        'texts' => [0 => 'LA PLUJA'],
        'sounds' => [0 => 'LA_PLUJA.wav'],
    ],
    '4' => [
        'image' => 'EL_RUIXAT.jpg',
        'texts' => [0 => 'EL RUIXAT'],
        'sounds' => [0 => 'EL_RUIXAT.wav'],
    ],
    '5' => [
        'image' => 'LA_BOIRA.jpg',
        'texts' => [0 => 'LA BOIRA'],
        'sounds' => [0 => 'LA_BOIRA.wav'],
    ],
    '6' => [
        'image' => 'LA_NEU.jpg',
        'texts' => [0 => 'LA NEU'],
        'sounds' => [0 => 'LA_NEU.wav'],
    ],
    '7' => [
        'image' => 'EL_FRED.jpg',
        'texts' => [0 => 'EL FRED'],
        'sounds' => [0 => 'EL_FRED.wav'],
    ],
    '8' => [
        'image' => 'LA_CALOR.jpg',
        'texts' => [0 => 'LA CALOR'],
        'sounds' => [0 => 'LA_CALOR.wav'],
    ],
    '9' => [
        'image' => 'LA_PRIMAVERA.jpg',
        'texts' => [0 => 'LA PRIMAVERA'],
        'sounds' => [0 => 'LA_PRIMAVERA.wav'],
    ],
    '10' => [
        'image' => 'ESTIU.jpg',
        'texts' => [0 => 'L\'ESTIU'],
        'sounds' => [0 => 'ESTIU.wav'],
    ],
    '11' => [
        'image' => 'LA_TARDOR.jpg',
        'texts' => [0 => 'LA TARDOR'],
        'sounds' => [0 => 'LA_TARDOR.wav'],
    ],
    '12' => [
        'image' => 'HIVERN.jpg',
        'texts' => [0 => 'L’HIVERN'],
        'sounds' => [0 => 'HIVERN.wav'],
    ],
];

@endphp

@extends('layouts.diaporama-audio',array('exercices' => $exercices, 'level' => $level, 'index' => $index))
