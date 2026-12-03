@php

$level = 5;
$index = 10;
$name = 'Oficina de Correus';

$exercices = [
    '01' => [
        'audio' => '05J01.wav',
        'questions' => ['2kg', '10kg', '5kg'],
        'answer' => 0,
    ],
    '02' => [
        'audio' => '05J02.wav',
        'questions' => ['5€', '7€', '17€'],
        'answer' => 1,
    ],
    '03' => [
        'audio' => '05J03.wav',
        'questions' => ['150 grams', '250 grams', '500 grams'],
        'answer' => 1,
    ],
    '04' => [
        'audio' => '05J04.wav',
        'questions' => ['4', '8', '10'],
        'answer' => 1,
    ],
    '05' => [
        'audio' => '05J05.wav',
        'questions' => ['4', '7', '8'],
        'answer' => 0,
    ],
    '06' => [
        'audio' => '05J06.wav',
        'questions' => ['160', '170', '180'],
        'answer' => 1,
    ],
    '07' => [
        'audio' => '05J07.wav',
        'questions' => ['2 o 3', '5 o 6', '7 o 8'],
        'answer' => 2,
    ],
    '08' => [
        'audio' => '05J08.wav',
        'questions' => ['3', '6', '7'],
        'answer' => 2,
    ],
    '09' => [
        'audio' => '05J09.wav',
        'questions' => ['6', '12', '24'],
        'answer' => 0,
    ],
    '10' => [
        'audio' => '05J10.wav',
        'questions' => ['1/2', '7', '3/4'],
        'answer' => 0,
    ],
    '11' => [
        'audio' => '05J11.wav',
        'questions' => ['2', '9', '18'],
        'answer' => 0,
    ],
    '12' => [
        'audio' => '05J12.wav',
        'questions' => ['5', '6', '7'],
        'answer' => 0,
    ],
    '13' => [
        'audio' => '05J13.wav',
        'questions' => ['580', '570', '670'],
        'answer' => 1,
    ],
    '14' => [
        'audio' => '05J14.wav',
        'questions' => ['2', '4', '6'],
        'answer' => 0,
    ],
];

@endphp

@extends('layouts.exercice-qcm-son-texte',array('exercices' => $exercices, 'level' => $level, 'index' => $index,
'name' => $name, 'step' => $index))
