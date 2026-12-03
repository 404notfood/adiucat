@php

$level = 6;
$index = 2;
$name = 'EL COS';

$exercices = [
    '1' => [
        'image' => 'EL TURMELL.jpg',
        'texts' => ['EL TURMELL'],
        'sounds' => ['EL TURMELL.wav'],
    ],
    '2' => [
        'image' => 'EL COLL.jpg',
        'texts' => ['EL COLL'],
        'sounds' => ['EL COLL.wav'],
    ],
    '3' => [
        'image' => 'EL MALUC.jpg',
        'texts' => ['EL MALUC'],
        'sounds' => ['EL MALUC.wav'],
    ],
    '4' => [
        'image' => 'ESTOMAC.jpg',
        'texts' => ['L’ESTÓMAC'],
        'sounds' => ['ESTOMAC.wav'],
    ],
    '5' => [
        'image' => 'EL COR.jpg',
        'texts' => ['EL COR'],
        'sounds' => ['EL COR.wav'],
    ],
    '6' => [
        'image' => 'EL GENOLL.jpg',
        'texts' => ['EL GENOLL'],
        'sounds' => ['EL GENOLL.wav'],
    ],
    '7' => [
        'image' => 'EL COLZE.jpg',
        'texts' => ['EL COLZE'],
        'sounds' => ['EL COLZE.wav'],
    ],
    '8' => [
        'image' => 'ESPATLLA.jpg',
        'texts' => ['L’ESPATLLA'],
        'sounds' => ['ESPATLLA.wav'],
    ],
    '9' => [
        'image' => 'ELS RONYONS.jpg',
        'texts' => ['ELS RONYONS'],
        'sounds' => ['ELS RONYONS.wav'],
    ],
    '10' => [
        'image' => 'ELS PULMONS.jpg',
        'texts' => ['ELS PULMONS'],
        'sounds' => ['ELS PULMONS.wav'],
    ],
];

@endphp

@extends('layouts.diaporama-audio', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name])
