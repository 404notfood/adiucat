@php

$level = 4;
$index = 5;

$name = 'Monument als Castellers';

$exercices = [
    '1' => [
        'images' => ['1-FAUX.jpg', '1-VRAI.jpg'],
        'audio' => '01.wav',
        'answer' => 1,
    ],
    '2' => [
        'images' => ['2-FAUX.jpg', '2-VRAI.jpg'],
        'audio' => '02.wav',
        'answer' => 1,
    ],
    '3' => [
        'images' => [ '3-VRAI.jpg', '3-FAUX.jpg'],
        'audio' => '03.wav',
        'answer' => 0,
    ],
    '4' => [
        'images' => ['4-FAUX.jpg', '4-VRAI.jpg'],
        'audio' => '04.wav',
        'answer' => 1,
    ],
    '5' => [
        'images' => ['5-VRAI.jpg', '5-FAUX.jpg'],
        'audio' => '05.wav',
        'answer' => 0,
    ],
    '6' => [
        'images' => ['6-VRAI.jpg', '6-FAUX.jpg'],
        'audio' => '06.wav',
        'answer' => 0,
    ],
    '7' => [
        'images' => ['7-VRAI.jpg', '7-FAUX.jpg'],
        'audio' => '07.wav',
        'answer' => 0,
    ],
    '8' => [
        'images' => ['8-FAUX.jpg', '8-VRAI.jpg'],
        'audio' => '08.wav',
        'answer' => 1,
    ],
    '9' => [
        'images' => ['9-FAUX.jpg', '9-VRAI.jpg'],
        'audio' => '09.wav',
        'answer' => 1,
    ],
    '10' => [
        'images' => ['10-VRAI.jpg', '10-FAUX.jpg'],
        'audio' => '10.wav',
        'answer' => 0,
    ]
];

@endphp

@extends('layouts.exercice-qcm-son-image',array('exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index))
