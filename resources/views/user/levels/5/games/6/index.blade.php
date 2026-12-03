@php

$level = 5;
$index = 6;
$name = 'Hospital Universitari';

$exercices = [
    '01' => [
        'text' => 'Mira, m’he comprat un ratolí sense fil.',
        'images' => ['CABLE ALIMENTACIO.jpg', 'RATOLI SS FIL.jpg', 'DISC DUR EXTERN.jpg'],
        'answer' => 1,
    ],
    '02' => [
        'text' => 'Tens una pantalla tàctil?',
        'images' => ['DIT PANTALLA.jpg', 'DISC DUR EXTERN.jpg', 'TECLAT.jpg'],
        'answer' => 0,
    ],
    '03' => [
        'text' => 'Amb el teclat català, és més fàcil escriure els accents.',
        'images' => ['AURICULARS.jpg', 'CABLE ALIMENTACIO.jpg', 'TECLAT QWERTY.jpg'],
        'answer' => 2,
    ],
    '04' => [
        'text' => 'Veus, ara que has buidat la paperera, has guanyat espai al disc. ',
        'images' => ['BAIXAR.jpg', 'PAPERERA.jpg', 'NOU EMAIL.jpg'],
        'answer' => 1,
    ],
    '05' => [
        'text' => 'No sento res, no tinc so. Els altaveus deuen ser apagats.',
        'images' => ['MUT BOTO.jpg', 'TECLAT.jpg', 'AURICULARS.jpg'],
        'answer' => 0,
    ],
    '06' => [
        'text' => 'Ai que se m’acaba la bateria. Me cal un endoll.',
        'images' => ['BATERIA PLENA.jpg', 'ENDOLL.jpg', 'CABLE INFORMATIC.jpg'],
        'answer' => 1,
    ],
    '07' => [
        'text' => 'Encara no he llegit el mail de la Judith.',
        'images' => ['NOU EMAIL.jpg', 'NUVOL.jpg', 'PAPERERA.jpg'],
        'answer' => 0,
    ],
    '08' => [
        'text' => "Abaixa el volum o posa't els auriculars! Em costa concentrar-me!",
        'images' => ['DISC DUR EXTERN.jpg', 'TECLAT.jpg', 'AURICULARS.jpg'],
        'answer' => 2,
    ],
    '09' => [
        'text' => "No recordo la meva contrasenya. N'hauré de demanar una altra.",
        'images' => ['BAIXAR.jpg', 'CONTRASENYA.jpg', 'SMS.jpg'],
        'answer' => 1,
    ],
    '10' => [
        'text' => 'Buida la paperera si vols guanyar espai al disc.',
        'images' => ['NUVOL.jpg', 'PAPERERA.jpg', 'NOU EMAIL.jpg'],
        'answer' => 1,
    ],
];

@endphp

@extends('layouts.exercice-qcm-texte-image', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
