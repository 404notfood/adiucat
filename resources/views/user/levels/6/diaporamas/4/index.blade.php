@php

$level = 6;
$index = 4;
$name = 'LA QUANTITAT';

$exercices = [
    '1' => [
        'image' => 'LA_CALOR.jpg',
        'texts' => ['A L’ESTIU AQUÍ, FA SEMPRE MOLTA CALOR.'],
        'sounds' => ['MOLTA CALOR.wav'],
    ],
    '2' => [
        'image' => 'MOLT.jpg',
        'texts' => ['AQUEST HOME SEMBLA MOLT ESTRESSAT.'],
        'sounds' => ['MOLT ESTRESSAT.wav'],
    ],
    '3' => [
        'image' => 'MOLTS LLIBRES.jpg',
        'texts' => ['A CASA TENIM MOLTS LLIBRES.'],
        'sounds' => ['MOLTS LLIBRES.wav'],
    ],
    '4' => [
        'image' => 'MOLTES FLORS.jpg',
        'texts' => ['A LA PRIMAVERA SURTEN MOLTES FLORS.'],
        'sounds' => ['MOLTES FLORS.wav'],
    ],
    '5' => [
        'image' => 'POC SAL.jpg',
        'texts' => ['SEMPRE AFEGEIXO UN POC DE SAL.'],
        'sounds' => ['UN POC DE SAL.wav'],
    ],
    '6' => [
        'image' => 'MES.jpg',
        'texts' => ['NO GRÀCIES, NO EN VULL MÉS.'],
        'sounds' => ['NO VULL MES.wav'],
    ],
    '7' => [
        'image' => 'MES2.jpg',
        'texts' => ['DOS MÉS DOS FAN QUATRE.'],
        'sounds' => ['DOS MES DOS.wav'],
    ],
    '8' => [
        'image' => 'PROU.jpg',
        'texts' => ['NO TINDREM PROU TEMPS.'],
        'sounds' => ['PROU TEMPS.wav'],
    ],
    '9' => [
        'image' => 'PROU2.jpg',
        'texts' => ['AQUESTA NOIA NO HA DORMIT PROU.'],
        'sounds' => ['DORMIR PROU.wav'],
    ],
    '10' => [
        'image' => 'MASSA TREBALL.jpg',
        'texts' => ['AQUEST HOME TÉ MASSA TREBALL.'],
        'sounds' => ['MASSA TREBALL.wav'],
    ],
    '11' => [
        'image' => 'GAIRE.jpg',
        'texts' => ['PER SORT, AIXÒ NO DURA GAIRE TEMPS.'],
        'sounds' => ['GAIRE TEMPS.wav'],
    ],
    '12' => [
        'image' => 'MASSA AIGUA.jpg',
        'texts' => ['POSES MASSA AIGUA!'],
        'sounds' => ['MASSA AIGUA.wav'],
    ],
];

@endphp

@extends('layouts.diaporama-audio', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name])
