@php

$level = 2;
$index = 5;

$name = 'Sóller';

$exercices = [
    '1' => [
        'image' => 'SOL.jpg',
        'audios' => ['EL NUVOL ES BLANC.wav', 'EL SOL ES CALENT.wav'],
        'answer' => 1,
    ],
    '2' => [
        'image' => 'NUVOLBLANC.jpg',
        'audios' => ['EL NUVOL ES BLANC.wav', 'EL SOL ES GROC.wav'],
        'answer' => 0,
    ],
    '3' => [
        'image' => 'GELAT.jpg',
        'audios' => ['EL GELAT ES FRED.wav', 'EL SOL ES CALENT.wav'],
        'answer' => 0,
    ],
    '4' => [
        'image' => 'NINPLORA.jpg',
        'audios' => ['LA NINA RIU.wav', 'EL NIN PLORA.wav'],
        'answer' => 1,
    ],
    '5' => [
        'image' => 'NINAJOGA.jpg',
        'audios' => ['LA NINA JOGA.wav', 'EL NIN PLORA.wav'],
        'answer' => 0,
    ],
    '6' => [
        'image' => 'GATGRIS.jpg',
        'audios' => ['EL GAT ES GRIS.wav', 'EL CA ES NEGRE.wav'],
        'answer' => 0,
    ],
    '7' => [
        'image' => 'CANEGRE.jpg',
        'audios' => ['EL CA ES NEGRE.wav', 'EL GAT ES GRIS.wav'],
        'answer' => 0,
    ],
    '8' => [
        'image' => 'TRAMVIAGROC.jpg',
        'audios' => ['BANYADOR BLAU.wav', 'EL TRAMVIA ES GROC.wav'],
        'answer' => 1,
    ],
    '9' => [
        'image' => 'MOTOVERMELLA.jpg',
        'audios' => ['LA VOTURA ES BLANCA.wav', 'LA MOTO ES VERMELLA.wav'],
        'answer' => 1,
    ],
    '10' => [
        'image' => 'VOTURABLANCA.jpg',
        'audios' => ['LA VOTURA ES BLANCA.wav', 'LA MOTO ES VERMELLA.wav'],
        'answer' => 0,
    ],
    '11' => [
        'image' => 'CASA MODERNA.jpg',
        'audios' => ['LA CASA ES MODERNA.wav', 'EL PONT ES VELL.wav'],
        'answer' => 0,
    ],
    '12' => [
        'image' => 'HOMEBANYAORBLAU.jpg',
        'audios' => ['BANYADOR BLANC.wav', 'BANYADOR BLAU.wav'],
        'answer' => 1,
    ],
];

@endphp

@extends('layouts.exercice-qcm-image-son', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
