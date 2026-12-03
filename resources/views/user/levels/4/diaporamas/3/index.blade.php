@php

$level = 4;
$index = 3;
$name = 'ELS OFICIS';

$exercices = [
    '1' => [
        'image' => 'CAMBRER.jpg',
        'texts' => ['EL CAMBRER'],
        'sounds' => ['EL CAMBRER.wav'],
    ],
    '2' => [
        'image' => 'CAMBRERA.jpg',
        'texts' => ['LA CAMBRERA'],
        'sounds' => ['LA CAMBRERA.wav'],
    ],
    '3' => [
        'image' => 'INFERMERA.jpg',
        'texts' => ['LA INFERMERA'],
        'sounds' => ['LA INFERMERA.wav'],
    ],
    '4' => [
        'image' => 'INFERMER.jpg',
        'texts' => ['L’INFERMER'],
        'sounds' => ['INFERMER.wav'],
    ],
    '5' => [
        'image' => 'CONDUCTOR.jpg',
        'texts' => ['EL CONDUCTOR'],
        'sounds' => ['EL CONDUCTOR.wav'],
    ],
    '6' => [
        'image' => 'CONDUCTORA.jpg',
        'texts' => ['LA CONDUCTORA'],
        'sounds' => ['LA CONDUCTORA.wav'],
    ],
    '7' => [
        'image' => 'ADVOCAT.jpg',
        'texts' => ['L’ADVOCAT'],
        'sounds' => ['ADVOCAT.wav'],
    ],
    '8' => [
        'image' => 'ADVOCADA.jpg',
        'texts' => ['L’ADVOCADA'],
        'sounds' => ['ADVOCADA.wav'],
    ],
    '9' => [
        'image' => 'PROFESSORA.jpg',
        'texts' => ['LA PROFESSORA'],
        'sounds' => ['LA PROFESSORA.wav'],
    ],
    '10' => [
        'image' => 'PROFESSOR.jpg',
        'texts' => ['EL PROFESSOR'],
        'sounds' => ['EL PROFESSOR.wav'],
    ],
    '11' => [
        'image' => 'METGE.jpg',
        'texts' => ['EL METGE'],
        'sounds' => ['EL METGE.wav'],
    ],
    '12' => [
        'image' => 'METGESSA.jpg',
        'texts' => ['LA METGESSA'],
        'sounds' => ['LA METGESSA.wav'],
    ],
];

@endphp

@extends('layouts.diaporama-audio', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name])
