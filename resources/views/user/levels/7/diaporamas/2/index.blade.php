@php

$level = 7;
$index = 2;
$name = 'EL BAR';

$exercices = [
    '1' => [
        'image' => '3 AMIGUES.jpg',
        'texts' => ['TRES AMIGUES MENGEN UNA PIZZA.'],
        'sounds' => ['3 AMIGUES.wav'],
    ],
    '2' => [
        'image' => '1 DONA.jpg',
        'texts' => ['UNA DONA SE SERVEIX UN GOT D’AIGUA'],
        'sounds' => ['1DONA.wav'],
    ],
    '3' => [
        'image' => '5 COCTELS.jpg',
        'texts' => ['ELS CINC CÒCTELS JA SÓN A PUNT'],
        'sounds' => ['5COCTELS.wav'],
    ],
    '4' => [
        'image' => '2 COLLEGUES.jpg',
        'texts' => ['DOS COL·LEGUES VEUEN UNA CERVESA'],
        'sounds' => ['2COLLEGUES.wav'],
    ],
    '5' => [
        'image' => 'COMANDA.jpg',
        'texts' => ['LA CAMBRERA PREN LA COMANDA'],
        'sounds' => ['COMANDA.wav'],
    ],
    '6' => [
        'image' => 'BON TEMPS.jpg',
        'texts' => ['JA QUE FA BON TEMPS, MENJAREM A FORA.'],
        'sounds' => ['BON TEMPS.wav'],
    ],
    '7' => [
        'image' => 'PALETS.jpg',
        'texts' => ['UN DIA ME CALDRÀ APRENDRE A MENJAR AMB PALETS'],
        'sounds' => ['PALETS.wav'],
    ],
    '8' => [
        'image' => 'TEL MA.jpg',
        'texts' => ['AVUI FEM MOLTES COSES AMB EL TELÈFON A LA MÀ'],
        'sounds' => ['TEL MA.wav'],
    ],
    '9' => [
        'image' => 'TOTHOM.jpg',
        'texts' => ['ELS DIES DE PARTIT, EL BAR S’OMPLE DE SEGUIDORS.'],
        'sounds' => ['TOTHOM.wav'],
    ],
    '10' => [
        'image' => 'MODERACIO.jpg',
        'texts' => ['QUI HA DE CONDUIR NO BEU, AQUESTA ÉS LA REGLA.'],
        'sounds' => ['MODERACIO.wav'],
    ],
];

@endphp

@extends('layouts.diaporama-audio', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name])
