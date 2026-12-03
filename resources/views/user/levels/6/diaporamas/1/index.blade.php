@php

$level = 6;
$index = 1;
$name = 'LA FAUNA';

$exercices = [
    '1' => [
        'image' => 'CABRA.jpg',
        'texts' => ['UNA CABRA'],
        'sounds' => ['CABRA.wav'],
    ],
    '2' => [
        'image' => 'CONILL.jpg',
        'texts' => ['UN CONILL'],
        'sounds' => ['CONILL.wav'],
    ],
    '3' => [
        'image' => 'CORB.jpg',
        'texts' => ['EL CORB'],
        'sounds' => ['CORB.wav'],
    ],
    '4' => [
        'image' => 'GAVINA.jpg',
        'texts' => ['GAVINA'],
        'sounds' => ['GAVINA.wav'],
    ],
    '5' => [
        'image' => 'LLEBRE.jpg',
        'texts' => ['UNA LLEBRE'],
        'sounds' => ['LLEBRE.wav'],
    ],
    '6' => [
        'image' => 'MARTA.jpg',
        'texts' => ['UNA MARTA'],
        'sounds' => ['MARTA.wav'],
    ],
    '7' => [
        'image' => 'MARMOTA.jpg',
        'texts' => ['UNA MARMOTA'],
        'sounds' => ['MARMOTA.wav'],
    ],
    // '8' => [
    //     'image' => '',
    //     'texts' => [''],
    //     'sounds' => [''],
    // ],
    '9' => [
        'image' => 'SENGLAR 1.jpg',
        'texts' => ['UN SENGLAR'],
        'sounds' => ['SENGLAR.wav'],
    ],
    '10' => [
        'image' => 'VACA.jpg',
        'texts' => ['UNA VACA'],
        'sounds' => ['VACA.wav'],
    ],
];

@endphp

@extends('layouts.diaporama-audio', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name])
