@php
$level = 2;
$index = 1;

$name = "BAR";

$exercices = [
    '1' => [
        'image' => 'UN_CAFE.jpg',
        'texts' => [0 => 'UN CAFÈ'],
        'sounds' => [0 => 'UN_CAFE.wav'],
    ],
    '2' => [
        'image' => 'UN_TALLAT.jpg',
        'texts' => [0 => 'UN TALLAT'],
        'sounds' => [0 => 'UN_TALLAT.wav'],
    ],
    '3' => [
        'image' => 'UN_TE.jpg',
        'texts' => [0 => 'UN TE'],
        'sounds' => [0 => 'UN_TE.wav'],
    ],
    '4' => [
        'image' => 'UNA_INFUSIO.jpg',
        'texts' => [0 => 'UNA INFUSIÓ'],
        'sounds' => [0 => 'UNA_INFUSIO.wav'],
    ],
    '5' => [
        'image' => 'SUC_TARONJA.jpg',
        'texts' => [0 => 'UN SUC DE TARONJA'],
        'sounds' => [0 => 'SUC_TARONJA.wav'],
    ],
    '6' => [
        'image' => 'SUC_POMA.jpg',
        'texts' => [0 => 'UN SUC DE POMA'],
        'sounds' => [0 => 'SUC_POMA.wav'],
    ],
    '7' => [
        'image' => 'GOT_VI.jpg',
        'texts' => [0 => 'UN GOT DE VI'],
        'sounds' => [0 => 'GOT_VI.wav'],
    ],
    '8' => [
        'image' => 'UNA_CANYA.jpg',
        'texts' => [0 => 'UNA CANYA'],
        'sounds' => [0 => 'UNA_CANYA.wav'],
    ],
    '9' => [
        'image' => 'UN_DIGESTIU.jpg',
        'texts' => [0 => 'UN DIGESTIU'],
        'sounds' => [0 => 'UN_DIGESTIU.wav'],
    ],
    '10' => [
        'image' => 'AIGUA_GAS.jpg',
        'texts' => [0 => 'UNA AIGUA AMB GAS'],
        'sounds' => [0 => 'AIGUA_GAS.wav'],
    ],
];

@endphp

@extends('layouts.diaporama-audio',array('exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name ))
