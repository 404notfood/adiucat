@php

$level = 4;
$index = 1;

$name = 'ELS LLEGUMS';

$exercices = [
    '1' => [
        'image' => 'COLLIR TOMATES.jpg',
        'texts' => ['A L’ESTIU COLLIM LES TOMATES'],
        'sounds' => ['01.wav'],
    ],
    '2' => [
        'image' => 'ALBERGINIA HORT.jpg',
        'texts' => ['SÓN ALBERGÍNIES DEL MEU HORT'],
        'sounds' => ['02wav.wav'],
    ],
    '3' => [
        'image' => 'PEBROTS.jpg',
        'texts' => ['EL PEBROT POT SER VERD, VERMELL O GROC'],
        'sounds' => ['03.wav'],
    ],
    '4' => [
        'image' => 'CARXOFA SALANCA.jpg',
        'texts' => ['LA CARXOFA CREIX MOLT BÉ A LA SALANCA'],
        'sounds' => ['04.wav'],
    ],
    '5' => [
        'image' => 'TRUMFES CAPCIR.jpg',
        'texts' => ['LES TRUMFES DEL CAPCIR SÓN MOLT BONES'],
        'sounds' => ['05.wav'],
    ],
    '6' => [
        'image' => 'PELAR CARROTES.jpg',
        'texts' => ['LES CARROTES S’HAN DE PELAR'],
        'sounds' => ['06.wav'],
    ],
    '7' => [
        'image' => 'FLOR CARABASSO.jpg',
        'texts' => ['LA FLOR DEL CARABASSÓ ÉS COMESTIBLE'],
        'sounds' => ['07.wav'],
    ],
    '8' => [
        'image' => 'CUA MONGETES.jpg',
        'texts' => ['CAL TALLAR LA CUA DE LES MONGETES'],
        'sounds' => ['08.wav'],
    ],
    '9' => [
        'image' => 'COLIFLOR.jpg',
        'texts' => ['AL ROSSELLÓ LA COLIFLOR CREIX TOT L’ANY'],
        'sounds' => ['09.wav'],
    ],
    '10' => [
        'image' => 'CALCOTS HIVERN.jpg',
        'texts' => ['ELS CALÇOTS ES MENGEN A L’HIVERN'],
        'sounds' => ['10.wav'],
    ],
];

@endphp

@extends('layouts.diaporama-audio', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name])
