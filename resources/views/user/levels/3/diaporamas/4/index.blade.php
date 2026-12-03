@php

$level = 3;
$index = 4;
$name = 'VERBS';

$exercices = [
    '1' => [
        'image' => 'RIURE.jpg',
        'texts' => ['RIURE'],
        'sounds' => ['RIURE.wav'],
    ],
    '2' => [
        'image' => 'PLORAR.jpg',
        'texts' => ['PLORAR'],
        'sounds' => ['PLORAR.wav'],
    ],
    '3' => [
        'image' => 'CALLAR.jpg',
        'texts' => ['CALLAR'],
        'sounds' => ['CALLAR.wav'],
    ],
    '4' => [
        'image' => 'XERRAR.jpg',
        'texts' => ['XERRAR'],
        'sounds' => ['XERRAR.wav'],
    ],
    '5' => [
        'image' => 'TOSSIR.jpg',
        'texts' => ['TOSSIR'],
        'sounds' => ['TOSSIR.wav'],
    ],
    '6' => [
        'image' => 'ESTERNUDAR.jpg',
        'texts' => ['ESTERNUDAR'],
        'sounds' => ['ESTERNUDAR.wav'],
    ],
    '7' => [
        'image' => 'ESCOLTAR.jpg',
        'texts' => ['ESCOLTAR'],
        'sounds' => ['ESCOLTAR.wav'],
    ],
    '8' => [
        'image' => 'VEURE.jpg',
        'texts' => ['VEURE'],
        'sounds' => ['VEURE.wav'],
    ],
    '9' => [
        'image' => 'CANTAR.jpg',
        'texts' => ['CANTAR'],
        'sounds' => ['CANTAR.wav'],
    ],
    '10' => [
        'image' => 'BALLAR.jpg',
        'texts' => ['BALLAR'],
        'sounds' => ['BALLAR.wav'],
    ],
];

@endphp

@extends('layouts.diaporama-audio', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name])
