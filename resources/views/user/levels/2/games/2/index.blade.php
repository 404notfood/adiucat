@php

$level = 2;
$index = 2;

$name = 'Formentera';

$exercices = [
    '1' => [
        'audio' => 'FA CALOR.wav',
        'images' => ['CALOR.jpg', 'FRED.jpg'],
        'answer' => 0,
    ],
    '2' => [
        'audio' => 'TINC FRED.wav',
        'images' => ['CALOR.jpg', 'FRED.jpg'],
        'answer' => 1,
    ],
    '3' => [
        'audio' => 'AVUI FA SOL.wav',
        'images' => ['PLUJA.jpg', 'SOL.jpg'],
        'answer' => 1,
    ],
    '4' => [
        'audio' => 'AVUI PLOU.wav',
        'images' => ['PLUJA.jpg', 'SOL.jpg'],
        'answer' => 0,
    ],
    '5' => [
        'audio' => 'TINC GANA.wav',
        'images' => ['GANA.jpg', 'SON.jpg'],
        'answer' => 0,
    ],
    '6' => [
        'audio' => 'UN QUILO DE POMES.wav',
        'images' => ['PERES.jpg', 'POMES.jpg'],
        'answer' => 1,
    ],
    '7' => [
        'audio' => 'DOS BITLLETS SISPLAU.wav',
        'images' => ['BARRA BAR.jpg', 'GUIXETA.jpg'],
        'answer' => 1,
    ],
    '8' => [
        'audio' => 'UN CAFE I UN SUC.wav',
        'images' => ['CAIXER.jpg', 'CAMBRER.jpg'],
        'answer' => 1,
    ],
    '9' => [
        'audio' => 'PUC PAGAR.wav',
        'images' => ['RELLOTGE.jpg', 'TARGETA.jpg'],
        'answer' => 1,
    ],
    '10' => [
        'audio' => 'QUINA HORA ES.wav',
        'images' => ['RELLOTGE.jpg', 'TARGETA.jpg'],
        'answer' => 0,
    ],
    '11' => [
        'audio' => 'ENCANATA LA PLUJA.wav',
        'images' => ['BONAPLUJA.jpg', 'MALAPLUJA.jpg'],
        'answer' => 0,
    ],
    '12' => [
        'audio' => 'NO AGRADA PLUJA.wav',
        'images' => ['BONAPLUJA.jpg', 'MALAPLUJA.jpg'],
        'answer' => 1,
    ],
];

@endphp

@extends('layouts.exercice-qcm-son-image',array('exercices' => $exercices, 'level' => $level, 'index' => $index, 'name'
=> $name, 'step' => $index))
