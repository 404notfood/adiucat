@php

$level = 1;
$index = 2;

$name = 'Prada';

$exercices = [
    '1' => [
        'images' => ['estacio esqui.jpg', 'estacio tren.jpg'],
        'audio' => 'ESTACIO TREN.wav',
        'answer' => 1,
    ],
    '2' => [
        'images' => ['gat.jpg', 'mercat.jpg'],
        'audio' => 'EL MERCAT.wav',
        'answer' => 1,
    ],
    '3' => [
        'images' => ['taula.jpg', 'quadre.jpg'],
        'audio' => 'LA TAULA.wav',
        'answer' => 0,
    ],
    '4' => [
        'images' => ['mar.jpg', 'muntanya.jpg'],
        'audio' => 'LA MUNTANYA.wav',
        'answer' => 1,
    ],
    '5' => [
        'images' => ['plat de sopa.jpg', 'sabo.jpg'],
        'audio' => 'PLAT DE SOPA.wav',
        'answer' => 0,
    ],
    '6' => [
        'images' => ['la neu.jpg', 'anell.jpg'],
        'audio' => 'LA NEU.wav',
        'answer' => 0,
    ],
    '7' => [
        'images' => ['planta.jpg', 'votura.jpg'],
        'audio' => 'LA VOTURA.wav',
        'answer' => 1,
    ],
    '8' => [
        'images' => ['poni.jpg', 'pont.jpg'],
        'audio' => 'EL PONT.wav',
        'answer' => 1,
    ],
    '9' => [
        'images' => ['el front.jpg', 'font.jpg'],
        'audio' => 'LA FONT.wav',
        'answer' => 1,
    ],
    '10' => [
        'images' => ['pomes.jpg', 'peres.jpg'],
        'audio' => 'LES POMES.wav',
        'answer' => 0,
    ],
    '11' => [
        'images' => ['formatges.jpg', 'iogurt.jpg'],
        'audio' => 'EL FORMATGE.wav',
        'answer' => 0,
    ],
    '' => [
        'images' => ['arbre.jpg', 'flor.jpg'],
        'audio' => 'ARBRE.wav',
        'answer' => 0,
    ],
];

@endphp

@extends('layouts.exercice-qcm-son-image',array('exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index))
