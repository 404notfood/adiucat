@php

$level = 5;
$index = 1;
$name = 'Seu Vella';

$exercices = [
    '1' => [
        'audio' => '01.wav',
        'images' => ['01-FAUX.jpg', '01-VRAI.jpg'],
        'answer' => 1,
    ],
    '2' => [
        'audio' => '02.wav',
        'images' => ['02-VRAI.jpg', '02-FAUX.jpg'],
        'answer' => 0,
    ],
    '3' => [
        'audio' => '03.wav',
        'images' => ['03-VRAI.jpg', '03-FAUX.jpg'],
        'answer' => 0,
    ],
    '4' => [
        'audio' => '04.wav',
        'images' => ['04-FAUX.jpg', '04-VRAI.jpg'],
        'answer' => 1,
    ],
    '5' => [
        'audio' => '05.wav',
        'images' => ['05-VRAI.jpg', '05-FAUX.jpg'],
        'answer' => 0,
    ],
    '6' => [
        'audio' => '06.wav',
        'images' => ['06-VRAI.jpg', '06-FAUX.jpg'],
        'answer' => 0,
    ],
    '7' => [
        'audio' => '07.wav',
        'images' => ['07-FAUX.jpg', '07-VRAI.jpg'],
        'answer' => 1,
    ],
    '8' => [
        'audio' => '08.wav',
        'images' => ['08-FAUX.jpg', '08-VRAI.jpg'],
        'answer' => 1,
    ],
    '9' => [
        'audio' => '09.wav',
        'images' => ['09-VRAI.jpg', '09-FAUX.jpg'],
        'answer' => 0,
    ],
    '10' => [
        'audio' => '10.wav',
        'images' => ['10-FAUX.jpg', '10-VRAI.jpg'],
        'answer' => 1,
    ],
    '11' => [
        'audio' => '11.wav',
        'images' => ['11-FAUX.jpg', '11-VRAI.jpg'],
        'answer' => 1,
    ],
    '12' => [
        'audio' => '12.wav',
        'images' => ['12-VRAI.jpg', '12-FAUX.jpg'],
        'answer' => 0,
    ],
];

@endphp

@extends('layouts.exercice-qcm-son-image', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
