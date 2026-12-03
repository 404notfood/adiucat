@php

$level = 7;
$index = 4;
$name = 'LA CASA';

$exercices = [
    '1' => [
        'image' => 'ASCENSOR.jpg',
        'texts' => ['L’ASCENSOR'],
        'sounds' => ['ASCENSOR.wav'],
    ],
    '2' => [
        'image' => 'PRIMER PIS.jpg',
        'texts' => ['EL PRIMER PIS'],
        'sounds' => ['primer pis.wav'],
    ],
    '3' => [
        'image' => 'SEGON PIS.jpg',
        'texts' => ['EL SEGON PIS'],
        'sounds' => ['SEGON PIS.wav'],
    ],
    '4' => [
        'image' => 'PASSADIS.jpg',
        'texts' => ['EL PASSADÍS'],
        'sounds' => ['elpassadis.wav'],
    ],
    '5' => [
        'image' => 'EL TIMBRE.jpg',
        'texts' => ['EL TIMBRE'],
        'sounds' => ['EL TIMBRE.wav'],
    ],
    '6' => [
        'image' => 'APARTAMENT.jpg',
        'texts' => ['L’APARTAMENT'],
        'sounds' => ['lapartament.wav'],
    ],
    '7' => [
        'image' => 'CUINA.jpg',
        'texts' => ['LA CUINA'],
        'sounds' => ['LA CUINA.wav'],
    ],
    '8' => [
        'image' => 'MENJADOR.jpg',
        'texts' => ['EL MENJADOR'],
        'sounds' => ['elmenjador.wav'],
    ],
    '9' => [
        'image' => 'CAMBRA.jpg',
        'texts' => ['LA CAMBRA'],
        'sounds' => ['LA CAMBRA.wav'],
    ],
    '10' => [
        'image' => 'BANY.jpg',
        'texts' => ['EL BANY'],
        'sounds' => ['elbany.wav'],
    ],
    '11' => [
        'image' => 'LA FINESTRA.jpg',
        'texts' => ['LA FINESTRA'],
        'sounds' => ['LA FINESTRA.wav'],
    ],
    '12' => [
        'image' => 'BALCO.jpg',
        'texts' => ['EL BALCÓ'],
        'sounds' => ['elbalco.wav'],
    ],
];

@endphp

@extends('layouts.diaporama-audio', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name])
