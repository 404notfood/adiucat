@php

$level = 2;
$index = 3;

$name = "VERBS";

$exercices = [
    '1' => [
        'image' => 'DORMIR.jpg',
        'texts' => [0 => 'DORMIR'],
        'sounds' => [0 => 'DORMIR.wav'],
    ],
    '2' => [
        'image' => 'DESPERTARSE.jpg',
        'texts' => [0 => 'DESPERTAR-SE'],
        'sounds' => [0 => 'DESPERTARSE.wav'],
    ],
    '3' => [
        'image' => 'CAMINAR.jpg',
        'texts' => [0 => 'CAMINAR'],
        'sounds' => [0 => 'CAMINAR.wav'],
    ],
    '4' => [
        'image' => 'CORRER.jpg',
        'texts' => [0 => 'CÓRRER'],
        'sounds' => [0 => 'CORRER.wav'],
    ],
    '5' => [
        'image' => 'BEURE.jpg',
        'texts' => [0 => 'BEURE'],
        'sounds' => [0 => 'BEURE.wav'],
    ],
    '6' => [
        'image' => 'MENJAR.jpg',
        'texts' => [0 => 'MENJAR'],
        'sounds' => [0 => 'MENJAR.wav'],
    ],
    '7' => [
        'image' => 'LLEGIR.jpg',
        'texts' => [0 => 'LLEGIR'],
        'sounds' => [0 => 'LLEGIR.wav'],
    ],
    '8' => [
        'image' => 'ESCRIURE.jpg',
        'texts' => [0 => 'ESCRIURE'],
        'sounds' => [0 => 'ESCRIURE.wav'],
    ],
    '9' => [
        'image' => 'MIRAR.jpg',
        'texts' => [0 => 'MIRAR'],
        'sounds' => [0 => 'MIRAR.wav'],
    ],
    '10' => [
        'image' => 'SENTIR.jpg',
        'texts' => [0 => 'SENTIR'],
        'sounds' => [0 => 'SENTIR.wav'],
    ],
];

@endphp

@extends('layouts.diaporama-audio',array('exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name))
