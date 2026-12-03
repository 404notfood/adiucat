@php

$level = 3;
$index = 1;
$name = 'LA CIUTAT';

$exercices = [
    '1' => [
        'image' => 'SEMAFOR VERD.jpg',
        'texts' => ['EL SEMÀFOR ÉS VERD'],
        'sounds' => ['SEMAFOR VERD.wav'],
    ],
    '2' => [
        'image' => 'IMMOBLE NOU.jpg',
        'texts' => ['AQUEST IMMOBLE ÉS NOU'],
        'sounds' => ['IMMOBLENOU.wav'],
    ],
    '3' => [
        'image' => 'NINGU PARADA.jpg',
        'texts' => ['NO HI HA NINGÚ A LA PARADA D’AUTOBÚS'],
        'sounds' => ['NINGU PARADA.wav'],
    ],
    '4' => [
        'image' => 'AVINGUDALLARGA.jpg',
        'texts' => ['L’AVINGUDA ÉS MOLT LLARGA'],
        'sounds' => ['AVINGUDALLARGA.wav'],
    ],
    '5' => [
        'image' => 'CARRER ESTRET.jpg',
        'texts' => ['AQUEST CARRER ÉS ESTRET'],
        'sounds' => ['CARRER ESTRET.wav'],
    ],
    '6' => [
        'image' => 'PLACA AMPLA.jpg',
        'texts' => ['LA PLAÇA ÉS AMPLA'],
        'sounds' => ['PLACA AMPLA.wav'],
    ],
    '7' => [
        'image' => 'PARC JOCS.jpg',
        'texts' => ['AL PARC HI HA JOCS'],
        'sounds' => ['PARC JOCS.wav'],
    ],
    '8' => [
        'image' => 'CASA VELLA.jpg',
        'texts' => ['AQUESTA CASA ÉS VELLA'],
        'sounds' => ['CASA VELLA.wav'],
    ],
    '9' => [
        'image' => 'CAIXER AUTOMATIC.jpg',
        'texts' => ['EL CAIXER AUTOMÀTIC NO FUNCIONA'],
        'sounds' => ['CAIXER AUTOMATIC.wav'],
    ],
    '10' => [
        'image' => 'PARQUING SUB.jpg',
        'texts' => ['AQUEST PÀRQUING ÉS SUBTERRANI'],
        'sounds' => ['PARQUING SUB.wav'],
    ],
];

@endphp

@extends('layouts.diaporama-audio', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name])
