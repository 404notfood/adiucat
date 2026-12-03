@php

$level = 6;
$index = 10;
$name = 'BERGA';

$exercices = [
    '1' => [
        'image' => '01 ALS AFORES.jpg',
        'audios' => ['AFORES.wav', 'CENTRE.wav', 'DARRERA.wav'],
        'answer' => 0,
    ],
    '2' => [
        'image' => '2 AL COSTAT.jpg',
        'audios' => ['BAIX.wav', 'DARRERA.wav', 'COSTAT.wav', ],
        'answer' => 2,
    ],
    '3' => [
        'image' => '3 AL CENTRE.jpg',
        'audios' => ['ALLA.wav', 'DALT.wav', 'CENTRE.wav', ],
        'answer' => 2,
    ],
    '4' => [
        'image' => '4 A DALT.jpg',
        'audios' => ['AFORES.wav', 'DARRERA.wav', 'DALT.wav'],
        'answer' => 2,
    ],
    '5' => [
        'image' => '5 CENTRE.jpg',
        'audios' => ['CENTRE.wav', 'AFORES.wav', 'BAIX.wav'],
        'answer' => 0,
    ],
    '6' => [
        'image' => '06 ALLA.jpg',
        'audios' => ['AQUI.wav', 'ALLA.wav', 'DARRERA.wav'],
        'answer' => 1,
    ],
    '7' => [
        'image' => '07 AQUI.jpg',
        'audios' => ['AFORES.wav', 'AQUI.wav', 'DARRERA.wav'],
        'answer' => 1,
    ],
    '8' => [
        'image' => '08 A BAIX.jpg',
        'audios' => ['BAIX.wav', 'COSTAT.wav', 'DINS.wav'],
        'answer' => 0,
    ],
    '9' => [
        'image' => '09 DARRERA.jpg',
        'audios' => ['BAIX.wav', 'DALT.wav', 'DARRERA.wav'],
        'answer' => 2,
    ],
];
@endphp

@extends('layouts.exercice-qcm-image-son', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
