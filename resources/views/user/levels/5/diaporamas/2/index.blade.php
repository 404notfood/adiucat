@php

$level = 5;
$index = 2;
$name = 'EL COS';

$exercices = [
    '1' => [
        'image' => '01 LA MA.jpg',
        'texts' => ['LA MÀ'],
        'sounds' => ['01 LA MA.wav'],
    ],
    '2' => [
        'image' => '02 EL PEU.jpg',
        'texts' => ['EL PEU'],
        'sounds' => ['02 EL PEU.wav'],
    ],
    '3' => [
        'image' => '03 ELS ULLS.jpg',
        'texts' => ['ELS ULLS'],
        'sounds' => ['03 ELS ULLS.wav'],
    ],
    '4' => [
        'image' => '04 LA BOCA.jpg',
        'texts' => ['LA BOCA'],
        'sounds' => ['04 LA BOCA.wav'],
    ],
    '5' => [
        'image' => '05 LES DENTS.jpg',
        'texts' => ['LES DENTS'],
        'sounds' => ['05 LES DENTS.wav'],
    ],
    '6' => [
        'image' => '06 ELS CABELLS.jpg',
        'texts' => ['ELS CABELLS'],
        'sounds' => ['06 ELS CABELLS.wav'],
    ],
    '7' => [
        'image' => '07 EL DIT.jpg',
        'texts' => ['EL DIT'],
        'sounds' => ['07 EL DIT.wav'],
    ],
    '8' => [
        'image' => '08 EL BRAC.jpg',
        'texts' => ['EL BRAÇ'],
        'sounds' => ['08 EL BRAC.wav'],
    ],
    '9' => [
        'image' => '09 ESQUENA.jpg',
        'texts' => ['L’ESQUENA'],
        'sounds' => ['09 ESQUENA.wav'],
    ],
    '10' => [
        'image' => '10 LA PANXA.jpg',
        'texts' => ['LA PANXA'],
        'sounds' => ['10 LA PANXA.wav'],
    ],
];

@endphp

@extends('layouts.diaporama-audio', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name])
