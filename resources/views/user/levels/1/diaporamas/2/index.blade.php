@php
$level = 1;
$index = 2;
$name = "24H DEL DIA";

$exercices = [
    '1' => [
        'image' => 'EL SOL.jpg',
        'texts' => [0 => 'EL SOL'],
        'sounds' => [0 => 'EL SOL.wav'],
    ],
    '2' => [
        'image' => 'LA LLUNA.jpg',
        'texts' => [0 => 'LA LLUNA'],
        'sounds' => [0 => 'LA LLUNA.wav'],
    ],
    '3' => [
        'image' => 'EL DIA.jpg',
        'texts' => [0 => 'EL DIA'],
        'sounds' => [0 => 'EL DIA.wav'],
    ],
    '4' => [
        'image' => 'LA NIT.jpg',
        'texts' => [0 => 'LA NIT'],
        'sounds' => [0 => 'LA NIT.wav'],
    ],
    '5' => [
        'image' => 'EL MATI.jpg',
        'texts' => [0 => 'EL MATÍ'],
        'sounds' => [0 => 'EL MATI.wav'],
    ],
    '6' => [
        'image' => 'ESMORZAR.jpg',
        'texts' => [0 => 'L’ESMORZAR'],
        'sounds' => [0 => 'ESMORZAR.wav'],
    ],
    '7' => [
        'image' => 'EL MIGDIA.jpg',
        'texts' => [0 => 'EL MIGDIA'],
        'sounds' => [0 => 'EL MIGDIA.wav'],
    ],
    '8' => [
        'image' => 'EL DINAR.jpg',
        'texts' => [0 => 'EL DINAR'],
        'sounds' => [0 => 'EL DINAR.wav'],
    ],
    '9' => [
        'image' => 'LA TARDA.jpg',
        'texts' => [0 => 'LA TARDA'],
        'sounds' => [0 => 'LA TARDA.wav'],
    ],
    '10' => [
        'image' => 'ESPERTINAR.jpg',
        'texts' => [0 => 'L’ESPERTINAR'],
        'sounds' => [0 => 'ESPERTINAR.wav'],
    ],
    '11' => [
        'image' => 'EL VESPRE.jpg',
        'texts' => [0 => 'EL VESPRE'],
        'sounds' => [0 => 'EL VESPRE.wav'],
    ],
    '12' => [
        'image' => 'EL SOPAR.jpg',
        'texts' => [0 => 'EL SOPAR'],
        'sounds' => [0 => 'EL SOPAR.wav'],
    ]
];
@endphp

@extends('layouts.diaporama-audio',array('exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name))
