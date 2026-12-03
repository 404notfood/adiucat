@php

$level = 3;
$index = 2;
$name = 'ELS PAISATGES';

$exercices = [
    '1' => [
        'image' => 'EL RIU.jpg',
        'texts' => ['EL RIU'],
        'sounds' => ['01 EL RIU.wav'],
    ],
    '2' => [
        'image' => 'EL CANAL.jpg',
        'texts' => ['EL CANAL'],
        'sounds' => ['02 EL CANAL.wav'],
    ],
    '3' => [
        'image' => 'EL MAR.jpg',
        'texts' => ['EL MAR'],
        'sounds' => ['03 EL MAR.wav'],
    ],
    '4' => [
        'image' => 'LA PLATJA.jpg',
        'texts' => ['LA PLATJA'],
        'sounds' => ['04 LA PLATJA.wav'],
    ],
    '5' => [
        'image' => 'EL LLAC.jpg',
        'texts' => ['EL LLAC'],
        'sounds' => ['05 EL LLAC.wav'],
    ],
    '6' => [
        'image' => 'LA PLANA.jpg',
        'texts' => ['LA PLANA'],
        'sounds' => ['06 LA PLANA.wav'],
    ],
    '7' => [
        'image' => 'LA VALL.jpg',
        'texts' => ['LA VALL'],
        'sounds' => ['07 LA VALL.wav'],
    ],
    '8' => [
        'image' => 'LA MUNTANYA.jpg',
        'texts' => ['LA MUNTANYA'],
        'sounds' => ['08 LA MUNTANYA.wav'],
    ],
    '9' => [
        'image' => 'EL CIM.jpg',
        'texts' => ['EL CIM'],
        'sounds' => ['09 EL CIM.wav'],
    ],
    '10' => [
        'image' => 'ILLA.jpg',
        'texts' => ['UNA ILLA'],
        'sounds' => ['UNA ILLA.wav'],
    ],
    '11' => [
        'image' => 'COVA.jpg',
        'texts' => ['UNA COVA'],
        'sounds' => ['UNA COVA.wav'],
    ],
    '12' => [
        'image' => 'VOLCA.jpg',
        'texts' => ['UN VOLCÀ'],
        'sounds' => [' UN VOLCA.wav'],
    ],
    '13' => [
        'image' => 'ESTANY.jpg',
        'texts' => ['L’ESTANY'],
        'sounds' => ['ESTANY.wav'],
    ],
];

@endphp

@extends('layouts.diaporama-audio', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name])
