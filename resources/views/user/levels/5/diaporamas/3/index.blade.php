@php

$level = 5;
$index = 3;
$name = 'ELS ALIMENTS';

$exercices = [
    '1' => [
        'image' => 'LA PASTA.jpg',
        'texts' => ['LA PASTA'],
        'sounds' => ['LA PASTA.wav'],
    ],
    '2' => [
        'image' => 'LES FAVES.jpeg',
        'texts' => ['LES FAVES'],
        'sounds' => ['LES FAVES.wav'],
    ],
    '3' => [
        'image' => 'ELS OUS.jpg',
        'texts' => ['ELS OUS'],
        'sounds' => ['ELS OUS.wav'],
    ],
    '4' => [
        'image' => 'ALL.jpg',
        'texts' => ['L’ALL'],
        'sounds' => ['ALL.wav'],
    ],
    '5' => [
        'image' => 'LA LLET.jpg',
        'texts' => ['LA LLET'],
        'sounds' => ['LA LLET.wav'],
    ],
    '6' => [
        'image' => 'ELS CIGRONS.jpg',
        'texts' => ['ELS CIGRONS'],
        'sounds' => ['ELS CIGRONSwav.wav'],
    ],
    '7' => [
        'image' => 'LA CARN.jpg',
        'texts' => ['LA CARN'],
        'sounds' => ['LA CARN.wav'],
    ],
    '8' => [
        'image' => 'ENCIAM.jpg',
        'texts' => ['L’ENCIAM'],
        'sounds' => ['ENCIAM.wav'],
    ],
    '9' => [
        'image' => 'EL FORMATGE.jpg',
        'texts' => ['EL FORMATGE'],
        'sounds' => ['EL FORMATGE.wav'],
    ],
    '10' => [
        'image' => 'LA CEBA.jpg',
        'texts' => ['LA CEBA'],
        'sounds' => ['LA CEBA.wav'],
    ],
    '11' => [
        'image' => 'EL VINAGRE.jpg',
        'texts' => ['EL VINAGRE'],
        'sounds' => ['EL VINAGRE.wav'],
    ],
    '12' => [
        'image' => 'LES LLENTIES.jpg',
        'texts' => ['LES LLENTIES'],
        'sounds' => ['LES LLENTIES.wav'],
    ],
];

@endphp

@extends('layouts.diaporama-audio', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name])
