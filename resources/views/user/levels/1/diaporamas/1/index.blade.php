@php

$level = 1;
$index = 1;

$name = "Transports";

$exercices = [
    '1' => [
        'image' => 'COTXE.jpg',
        'texts' => [0 => 'UN COTXE'],
        'sounds' => [0 => 'UN COTXE.wav'],
    ],
    '2' => [
        'image' => 'TAXI.jpg',
        'texts' => [0 => 'UN TAXI'],
        'sounds' => [0 => 'UN TAXI.wav'],
    ],
    '3' => [
        'image' => 'BUS.jpg',
        'texts' => [0 => 'EL BUS'],
        'sounds' => [0 => 'EL BUS.wav'],
    ],
    '4' => [
        'image' => 'METRO.jpg',
        'texts' => [0 => 'EL METRO'],
        'sounds' => [0 => 'EL METRO.wav'],
    ],
    '5' => [
        'image' => 'TRAMVIA.jpg',
        'texts' => [0 => 'UN TRAMVIA'],
        'sounds' => [0 => 'UN TRAMVIA.wav'],
    ],
    '6' => [
        'image' => 'BICICLETA.jpg',
        'texts' => [0 => 'UNA BICICLETA'],
        'sounds' => [0 => 'UNA BICICLETA.wav'],
    ],
    '7' => [
        'image' => 'PATINET.jpg',
        'texts' => [0 => 'UN PATINET'],
        'sounds' => [0 => 'UN PATINET.wav'],
    ],
    '8' => [
        'image' => 'CAMIO.jpg',
        'texts' => [0 => 'UN CAMIÓ'],
        'sounds' => [0 => 'UN CAMIO.wav'],
    ],
    '9' => [
        'image' => 'MOTO.jpg',
        'texts' => [0 => 'UNA MOTO'],
        'sounds' => [0 => 'UNA MOTO.wav'],
    ],
    '10' => [
        'image' => 'AVIO.jpg',
        'texts' => [0 => 'UN AVIÓ'],
        'sounds' => [0 => 'UN AVIO.wav'],
    ],
    '11' => [
        'image' => 'HELICOPTER.jpg',
        'texts' => [0 => 'UN HELICÒPTER'],
        'sounds' => [0 => 'UN HELICOPTER.wav'],
    ],
    '12' => [
        'image' => 'DRON.jpg',
        'texts' => [0 => 'UN DRON'],
        'sounds' => [0 => 'UN DRON.wav'],
    ]
];
@endphp

@extends('layouts.diaporama-audio',array('exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name))
