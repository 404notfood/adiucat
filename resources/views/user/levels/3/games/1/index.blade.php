@php

$level = 3;
$index = 1;

$name = 'Ciutat de les ciències';

$exercices = [
    '1' => [
        'images' => ['01-FAUX.jpg', '01-VRAI.jpg'],
        'audio' => '01.wav',
        'answer' => 1,
    ],
    '2' => [
        'images' => ['02-FAUX.jpg', '02-VRAI.jpg'],
        'audio' => '02.wav',
        'answer' => 1,
    ],
    '3' => [
        'images' => ['03-VRAI.jpg', '03-FAUX.jpg'],
        'audio' => '03.wav',
        'answer' => 0,
    ],
    '4' => [
        'images' => ['04-FAUX.jpg', '04-VRAI.jpg'],
        'audio' => '04.wav',
        'answer' => 1,
    ],
    '5' => [
        'images' => ['05-VRAI.jpg', '05-FAUX.jpg'],
        'audio' => '05.wav',
        'answer' => 0,
    ],
    '6' => [
        'images' => ['06-VRAI.jpg', '06-FAUX.jpg'],
        'audio' => '06.wav',
        'answer' => 0,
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
        'images' => ['09-FAUX.jpg', '09-VRAI.jpg'],
        'audio' => '09.wav',
        'answer' => 1,
    ],
    '10' => [
        'images' => ['10-VRAI.jpg', '10-FAUX.jpg'],
        'audio' => '10.wav',
        'answer' => 0,
    ],
    '11' => [
        'images' => ['11-VRAI.jpg', '11-FAUX.jpg'],
        'audio' => '11.wav',
        'answer' => 0,
    ],
    '12' => [
        'images' => ['12-FAUX.jpg', '12-VRAI.jpg'],
        'audio' => '12.wav',
        'answer' => 1,
    ],
];

@endphp

@extends('layouts.exercice-qcm-son-image', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
