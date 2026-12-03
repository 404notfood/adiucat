@php

$level = 7;
$index = 1;
$name = 'ELS ALIMENTS';

$exercices = [
    '1' => [
        'image' => 'ANXOVES.jpg',
        'texts' => ['LES ANXOVES'],
        'sounds' => ['LES ANXOVES.wav'],
    ],
    '2' => [
        'image' => 'EL BISTEC.jpg',
        'texts' => ['EL BISTEC'],
        'sounds' => ['EL BISTEC.wav'],
    ],
    '3' => [
        'image' => 'SALMO.jpg',
        'texts' => ['EL SALMÓ'],
        'sounds' => ['EL SALMO.wav'],
    ],
    '4' => [
        'image' => 'EL POLLASTRE.jpg',
        'texts' => ['EL POLLASTRE'],
        'sounds' => ['EL POLLASTRE.wav'],
    ],
    '5' => [
        'image' => 'TRUITA OUS.jpg',
        'texts' => ['LA TRUITA'],
        'sounds' => ['LATRUITA.wav'],
    ],
    '6' => [
        'image' => 'HAMBURGUESA.jpg',
        'texts' => ['L’HAMBURGUESA'],
        'sounds' => ['HAMBURGUESA.wav'],
    ],
    '7' => [
        'image' => 'TRUITA PEIX.jpg',
        'texts' => ['LA TRUITA'],
        'sounds' => ['TRUITA.wav'],
    ],
    '8' => [
        'image' => 'LA COSTELLA.jpg',
        'texts' => ['LA COSTELLA'],
        'sounds' => ['LA COSTELLA.wav'],
    ],
    '9' => [
        'image' => 'GAMBES.jpg',
        'texts' => ['LES GAMBES'],
        'sounds' => ['LES GAMBES.wav'],
    ],
    '10' => [
        'image' => 'LA SALSITXA.jpg',
        'texts' => ['LA SALSITXA'],
        'sounds' => ['LA SALSITXA.wav'],
    ],
    '11' => [
        'image' => 'GAMBETES.jpg',
        'texts' => ['LES GAMBETES'],
        'sounds' => ['LES GAMBETES.wav'],
    ],
];

@endphp

@extends('layouts.diaporama-audio', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name])
