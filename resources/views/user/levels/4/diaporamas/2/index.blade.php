@php

$level = 4;
$index = 2;
$name = 'INFORMÀTICA';

$exercices = [
    '1' => [
        'image' => '01_TECLAT.jpg',
        'texts' => ['EL TECLAT'],
        'sounds' => ['01_EL_TECLAT.wav'],
    ],
    '2' => [
        'image' => '02_LA_PANTALLA.jpg',
        'texts' => ['LA PANTALLA'],
        'sounds' => ['02_LA_PANTALLA.wav'],
    ],
    '3' => [
        'image' => '03_RATOLI.jpg',
        'texts' => ['EL RATOLÍ'],
        'sounds' => ['03_EL_RATOLI.wav'],
    ],
    '4' => [
        'image' => '04_EL_CABLE.jpg',
        'texts' => ['EL CABLE'],
        'sounds' => ['04_EL_CABLE.wav'],
    ],
    '5' => [
        'image' => '05_LA_TAULETA.jpg',
        'texts' => ['LA TAULETA'],
        'sounds' => ['05_LA_TAULETA.wav'],
    ],
    '6' => [
        'image' => '06_PANTALLA_TACTIL.jpg',
        'texts' => ['LA PANTALLA TÀCTIL'],
        'sounds' => ['06_PANTALLA_TACTIL.wav'],
    ],
    '7' => [
        'image' => '07_LA_XARXA.jpg',
        'texts' => ['LA XARXA'],
        'sounds' => ['07_LA_XARXA.wav'],
    ],
    '8' => [
        'image' => '08_USUARI.jpg',
        'texts' => ['L’USUARI'],
        'sounds' => ['08_USUARI.wav'],
    ],
    '9' => [
        'image' => '09_CONTRASENYA.jpg',
        'texts' => ['LA CONTRASENYA'],
        'sounds' => ['09_LA_CONTRASENYA.wav'],
    ],
    '10' => [
        'image' => '10_CORREU_ELECTRONIC.jpg',
        'texts' => ['EL CORREU ELECTRÒNIC'],
        'sounds' => ['10_CORREU_ELECTRONIC.wav'],
    ],
    '11' => [
        'image' => '11_LLEGIR_ARTICLE.jpg',
        'texts' => ['LLEGIR UN ARTICLE'],
        'sounds' => ['11_LLEGIR_ARTICLE.wav'],
    ],
    '12' => [
        'image' => '12_MIRAR_VIDEO.jpg',
        'texts' => ['MIRAR UN VÍDEO'],
        'sounds' => ['12_MIRAR_VIDEO.wav'],
    ],
    '13' => [
        'image' => '13_TECLEJAR_TEXT.jpg',
        'texts' => ['TECLEJAR UN TEXT'],
        'sounds' => ['13_TECLEJAR_TEXT.wav'],
    ],
];

@endphp

@extends('layouts.diaporama-audio', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name])
