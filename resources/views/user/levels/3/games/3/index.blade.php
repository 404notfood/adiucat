@php

$level = 3;
$index = 3;

$name = 'Mercat de Colon';

$exercices = [
    '1' => [
        'audios' => ['01-VRAI.wav','01-FAUX.wav'],
        'image' => '01.jpg',
        'answer' => 0,
    ],
    '2' => [
        'audios' => ['02-FAUX.wav', '02-VRAI.wav'],
        'image' => '02.jpg',
        'answer' => 1,
    ],
    '3' => [
        'audios' => ['03-VRAI.wav', '03-FAUX.wav'],
        'image' => '03.jpg',
        'answer' => 0,
    ],
    '4' => [
        'audios' => ['04-FAUX.wav', '04-VRAI.wav'],
        'image' => '04.jpg',
        'answer' => 1,
    ],
    '5' => [
        'audios' => ['05-VRAI.wav', '05-FAUX.wav'],
        'image' => '05.jpg',
        'answer' => 0,
    ],
    '6' => [
        'audios' => ['06-VRAI.wav', '06-FAUX.wav'],
        'image' => '06.jpg',
        'answer' => 0,
    ],
    '7' => [
        'audios' => ['07-FAUX.wav', '07-VRAI.wav'],
        'image' => '07.jpg',
        'answer' => 1,
    ],
    '8' => [
        'audios' => ['08-VRAI.wav', '08-FAUX.wav'],
        'image' => '08.jpg',
        'answer' => 0,
    ],
    '9' => [
        'audios' => ['09-VRAI.wav', '09-FAUX.wav'],
        'image' => '09.jpg',
        'answer' => 0,
    ],
    '10' => [
        'audios' => ['10-FAUX.wav', '10-VRAI.wav'],
        'image' => '10.jpg',
        'answer' => 1,
    ]
];

@endphp

@extends('layouts.exercice-qcm-image-son',array('exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index))
