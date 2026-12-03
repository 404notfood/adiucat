@php

$level = 1;
$index = 1;

$name = 'Perpinyà';

$exercices = [
    '1' => [
        'image' => '1.jpg',
        'questions' => ['aigua', 'pa', 'cervesa'],
        'answer' => 0,
    ],
    '2' => [
        'image' => '2.jpg',
        'questions' => ['sal', 'pebre', 'cervesa'],
        'answer' => 1,
    ],
    '3' => [
        'image' => '3.jpg',
        'questions' => ['aigua', 'oli', 'sucre'],
        'answer' => 1,
    ],
    '4' => [
        'image' => '4.jpg',
        'questions' => ['cervesa', 'oli', 'sal'],
        'answer' => 0,
    ],
    '5' => [
        'image' => '5.jpg',
        'questions' => ['aigua', 'sucre', 'sal'],
        'answer' => 2,
    ],
    '6' => [
        'image' => '6.jpg',
        'questions' => ['sucre', 'oli', 'pa'],
        'answer' => 0,
    ],
    '7' => [
        'image' => '7.jpg',
        'questions' => ['pa', 'sucre', 'vi'],
        'answer' => 0,
    ],
    '8' => [
        'image' => '8.jpg',
        'questions' => ['sal', 'pebre', 'vi'],
        'answer' => 2,
    ],
];

@endphp

@extends('layouts.exercice-qcm-image-texte',array('exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index))
