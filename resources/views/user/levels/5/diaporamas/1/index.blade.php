@php

$level = 5;
$index = 1;
$name = 'VERBS';

$exercices = [
    '1' => [
        'image' => '01 CONDUIR.jpg',
        'texts' => ['CONDUIR'],
        'sounds' => ['01 CONDUIR.wav'],
    ],
    '2' => [
        'image' => '02 FRENAR.jpg',
        'texts' => ['FRENAR'],
        'sounds' => ['02 FRENAR.wav'],
    ],
    '3' => [
        'image' => '03 OBRIR.jpg',
        'texts' => ['OBRIR'],
        'sounds' => ['03 OBRIR.wav'],
    ],
    '4' => [
        'image' => '04 TANCAR.jpg',
        'texts' => ['TANCAR'],
        'sounds' => ['04 TANCAR.wav'],
    ],
    '5' => [
        'image' => '05 GUANYAR.jpg',
        'texts' => ['GUANYAR'],
        'sounds' => ['05 GUANYAR.wav'],
    ],
    '6' => [
        'image' => '06 PERDRE.jpg',
        'texts' => ['PERDRE'],
        'sounds' => ['06 PERDRE.wav'],
    ],
    '7' => [
        'image' => '07 TREBALLAR.jpg',
        'texts' => ['TREBALLAR'],
        'sounds' => ['07 TREBALLAR.wav'],
    ],
    '8' => [
        'image' => '08 DESCANSAR.jpg',
        'texts' => ['DESCANSAR'],
        'sounds' => ['08 DESCANSAR.wav'],
    ],
    '9' => [
        'image' => '09 DIBUIXAR.jpg',
        'texts' => ['DIBUIXAR'],
        'sounds' => ['09 DIBUIXAR.wav'],
    ],
    '10' => [
        'image' => '10 PINTAR.jpg',
        'texts' => ['PINTAR'],
        'sounds' => ['10 PINTAR.wav'],
    ],
];

@endphp

@extends('layouts.diaporama-audio', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name])
