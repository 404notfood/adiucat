@php

$level = 4;
$index = 4;
$name = 'LES FRUITES';

$exercices = [
    '1' => [
        'image' => 'ALBERCOC.jpg',
        'texts' => ['L’ALBERCOC'],
        'sounds' => ['ALBERCOC.wav'],
    ],
    '2' => [
        'image' => 'KIWI.jpg',
        'texts' => ['EL KIWI'],
        'sounds' => ['EL KIWI.wav'],
    ],
    '3' => [
        'image' => 'PRESSEC.jpg',
        'texts' => ['EL PRÉSSEC'],
        'sounds' => ['EL PRESSEC.wav'],
    ],
    '4' => [
        'image' => 'RAIM.jpg',
        'texts' => ['EL RAÏM'],
        'sounds' => ['EL RAIM.wav'],
    ],
    '5' => [
        'image' => 'CIRERA.jpg',
        'texts' => ['LA CIRERA'],
        'sounds' => ['LA CIRERA.wav'],
    ],
    '6' => [
        'image' => 'LLIMONA.jpg',
        'texts' => ['LA LLIMONA'],
        'sounds' => ['LA LLIMONA.wav'],
    ],
    '7' => [
        'image' => 'MADUIXA.jpg',
        'texts' => ['LA MADUIXA'],
        'sounds' => ['LA MADUIXA.wav'],
    ],
    '8' => [
        'image' => 'PERA.jpg',
        'texts' => ['LA PERA'],
        'sounds' => ['LA PERA.wav'],
    ],
    '9' => [
        'image' => 'PRUNA.jpg',
        'texts' => ['LA PRUNA'],
        'sounds' => ['LA PRUNA.wav'],
    ],
    '10' => [
        'image' => 'TARONJA.jpg',
        'texts' => ['LA TARONJA'],
        'sounds' => ['LA TARONJA.wav'],
    ],
    '11' => [
        'image' => 'POMA.jpg',
        'texts' => ['LA POMA'],
        'sounds' => ['LA POMA.wav'],
    ],
    '12' => [
        'image' => 'MAGRANA.jpg',
        'texts' => ['LA MAGRANA'],
        'sounds' => ['LA MAGRANA.wav'],
    ],
];

@endphp

@extends('layouts.diaporama-audio', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name])
