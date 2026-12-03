@php

$level = 3;
$index = 3;
$name = 'LES MESURES';

$exercices = [
    '1' => [
        'image' => 'CASA GRAN.jpg',
        'texts' => ['UNA CASA GRAN'],
        'sounds' => ['CASA GRAN.wav'],
    ],
    '2' => [
        'image' => 'CASA PETITA.jpg',
        'texts' => ['UNA CASA PETITA'],
        'sounds' => ['CASA PETITA.wav'],
    ],
    '3' => [
        'image' => 'CABELLS LLARGS.jpg',
        'texts' => ['ELS CABELLS LLARGS'],
        'sounds' => ['CABELLS LLARGS.wav'],
    ],
    '4' => [
        'image' => 'CABELLS CURTS.jpg',
        'texts' => ['ELS CABELLS CURTS'],
        'sounds' => ['CABELLS CURTS.wav'],
    ],
    '5' => [
        'image' => 'GOT PLE.jpg',
        'texts' => ['UN GOT PLE'],
        'sounds' => ['GOT PLE.wav'],
    ],
    '6' => [
        'image' => 'GOT BUID.jpg',
        'texts' => ['UN GOT BUID'],
        'sounds' => ['GOT BUID.wav'],
    ],
    '7' => [
        'image' => 'HOME PRIM.jpg',
        'texts' => ['UN HOME PRIM'],
        'sounds' => ['HOME PRIM.wav'],
    ],
    '8' => [
        'image' => 'HOME GRAS.jpg',
        'texts' => ['UN HOME GRAS'],
        'sounds' => ['HOME GRAS.wav'],
    ],
    '9' => [
        'image' => 'SAC LLEUGER.jpg',
        'texts' => ['UN SAC LLEUGER'],
        'sounds' => ['SAC LLEUGER.wav'],
    ],
    '10' => [
        'image' => 'SAC FEIXUC.jpg',
        'texts' => ['UN SAC FEIXUC'],
        'sounds' => ['SAC FEIXUC.wav'],
    ],
    '11' => [
        'image' => 'DONA ALTA.jpg',
        'texts' => ['UNA DONA ALTA'],
        'sounds' => ['DONA ALTA.wav'],
    ],
    '12' => [
        'image' => 'DONA BAIXA.jpg',
        'texts' => ['UNA DONA BAIXA'],
        'sounds' => ['DONA BAIXA.wav'],
    ],
];

@endphp

@extends('layouts.diaporama-audio', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name])
