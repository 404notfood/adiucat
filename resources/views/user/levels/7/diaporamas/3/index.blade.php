@php

$level = 7;
$index = 3;
$name = 'LA CIUTAT';

$exercices = [
    '1' => [
        'image' => 'DIAGONAL.jpg',
        'texts' => ["LA DIAGONAL ÉS L'AVINGUDA MÉS LLARGA DE LA CIUTAT."],
        'sounds' => ['DIAGONAL.wav'],
    ],
    '2' => [
        'image' => 'ARENES.jpg',
        'texts' => ['A BARCELONA LA CORRIDA ÉS PROHIBIDA.'],
        'sounds' => ['ARENES.wav'],
    ],
    '3' => [
        'image' => 'EIXAMPLE.jpg',
        'texts' => ['EL BARRI DE L’EIXAMPLE ÉS UN MOSAIC DE BLOCS.'],
        'sounds' => ['EIXAMPLE.wav'],
    ],
    '4' => [
        'image' => 'EL PORT.jpg',
        'texts' => ['CADA ANY, 3 MILIONS DE CONTENIDORS TRANSITEN PEL PORT DE BARCELONA.'],
        'sounds' => ['PORT.wav'],
    ],
    '5' => [
        'image' => 'GOTIC.jpg',
        'texts' => ['EL BARRI GÒTIC FORMA UN CONJUNT DE CARRERS ESTRETS.'],
        'sounds' => ['GOTIC.wav'],
    ],
    '6' => [
        'image' => 'MONTJUIC.jpg',
        'texts' => ['HI HA UN TELEFÈRIC QUE PUJA FINS A LA MUNTANYA DE MONTJUÏC.'],
        'sounds' => ['MONTJUIC.wav'],
    ],
    '7' => [
        'image' => 'MONTSERRAT.jpg',
        'texts' => ['MOLT A PROP DE BARCELONA, EL MONESTIR DE MONTSERRAT ATREU PELEGRINS I TURISTES.'],
        'sounds' => ['MONTSERRAT.wav'],
    ],
    '8' => [
        'image' => 'PARC GUELL.jpg',
        'texts' => ['EL PARC GÜELL OFEREIX UNA VISTA PANORÀMICA SOBRE LA CIUTAT.'],
        'sounds' => ['GUELL.wav'],
    ],
    '9' => [
        'image' => 'SAGRADA FAMILIA.jpg',
        'texts' => ['LA SAGRADA FAMÍLIA PODRIA SER ACABADA EL 2026.'],
        'sounds' => ['SAGRADA.wav'],
    ],
    '10' => [
        'image' => 'TURISME.jpg',
        'texts' => ['A BARCELONA HI HA TURISTES ELS 365 DIES DE L’ANY.'],
        'sounds' => ['TUSISME.wav'],
    ],
];

@endphp

@extends('layouts.diaporama-audio', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name])
