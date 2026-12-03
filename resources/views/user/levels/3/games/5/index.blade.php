@php

$level = 3;
$index = 5;

$name = 'Jardí botànic';

$exercices = [
    '1' => [
        'images' => ['01-VRAI.jpg', '01-FAUX.jpg'],
        'audio' => '01.wav',
        'answer' => 0,
    ],
    '2' => [
        'images' => ['02-FAUX.jpg', '02-VRAI.jpg'],
        'audio' => '02.wav',
        'answer' => 1,
    ],
    '3' => [
        'images' => [ '03-FAUX.jpg', '03-VRAI.jpg'],
        'audio' => '03.wav',
        'answer' => 1,
    ],
    '4' => [
        'images' => ['04-VRAI.jpg', '04-FAUX.jpg'],
        'audio' => '04.wav',
        'answer' => 0,
    ],
    '5' => [
        'images' => ['05-VRAI.jpg', '05-FAUX.jpg'],
        'audio' => '05.wav',
        'answer' => 0,
    ],
    '6' => [
        'images' => ['06-FAUX.jpg', '06-VRAI.jpg'],
        'audio' => '06.wav',
        'answer' => 1,
    ],
    '7' => [
        'images' => ['07-VRAI.jpg', '07-FAUX.jpg'],
        'audio' => '07.wav',
        'answer' => 0,
    ],
    '8' => [
        'images' => ['08-FAUX.jpg', '08-VRAI.jpg'],
        'audio' => '08.wav',
        'answer' => 1,
    ],
    '9' => [
        'images' => ['09-VRAI.jpg' , '09-FAUX.jpg'],
        'audio' => '09.wav',
        'answer' => 0,
    ],
    '10' => [
        'images' => ['10-VRAI.jpg', '10-FAUX.jpg'],
        'audio' => '10.wav',
        'answer' => 0,
    ]
];

@endphp

@extends('layouts.exercice-qcm-son-image',array('exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index))
