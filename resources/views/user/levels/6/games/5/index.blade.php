@php

$level = 6;
$index = 5;
$name = 'NÚRIA';

$exercices = [
    '1' => [
        'image' => 'BOLET.jpg',
        'audios' => ['BURRIQUET.wav', 'UN AVET.wav', 'UN BOLET.wav'],
        'answer' => 2,
    ],
    '2' => [
        'image' => 'CABIROL.jpg',
        'audios' => ['ISARD.wav', 'SENGLAR.wav', 'CABIROL.wav'],
        'answer' => 2,
    ],
    '3' => [
        'image' => 'ERICO.jpg',
        'audios' => ['ERICO.wav', 'LLEBRE.wav', 'MARTA.wav'],
        'answer' => 0,
    ],
    '4' => [
        'image' => 'ESQUIROL.jpg',
        'audios' => ['GUINEU.wav', 'MARMOTA.wav', 'ESQUIROL.wav'],
        'answer' => 2,
    ],
    '5' => [
        'image' => 'GARSA.jpg',
        'audios' => ['CORB.wav', 'MERLA.wav', 'GARSA.wav'],
        'answer' => 2,
    ],
    '6' => [
        'image' => 'GRANOTA.jpg',
        'audios' => ['GRANOTA.wav', 'GUILLA.wav', 'LLEBRE.wav'],
        'answer' => 0,
    ],
    '7' => [
        'image' => 'GUILLA.jpg',
        'audios' => ['CONILL.wav', 'VACA.wav', 'GUILLA.wav'],
        'answer' => 2,
    ],
    '8' => [
        'image' => 'PI.jpg',
        'audios' => ['FAIG.wav', 'UN PI.wav', 'PLATANA.wav'],
        'answer' => 1,
    ],
    '9' => [
        'image' => 'ROURE.jpg',
        'audios' => ['ROURE.wav', 'RAURE.wav', 'UN RIURE.wav'],
        'answer' => 0,
    ],
    '10' => [
        'image' => 'SENGLAR.jpg',
        'audios' => ['SENGLAR.wav', 'CAPGROS.wav', 'MUFLO.wav'],
        'answer' => 0,
    ],
    '11' => [
        'image' => 'LLEBRE.jpg',
        'audios' => ['CABRA.wav', 'LLEBRE.wav', 'GUINEU.wav'],
        'answer' => 1,
    ],
    '12' => [
        'image' => 'ALIGA.jpg',
        'audios' => ['GAVINA.wav', 'PASSARELL.wav', 'ALIGA.wav'],
        'answer' => 2,
    ],
];
@endphp

@extends('layouts.exercice-qcm-image-son', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
