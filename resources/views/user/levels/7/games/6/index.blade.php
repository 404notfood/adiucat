@php

$level = 7;
$index = 6;
$name = 'Plaça Catalunya';

$exercices = [
    '1' => [
        'audio' => '01 BAIX.wav',
        'images' => [ '01-GOSSET.jpg', '01-ELEFANT.jpg', '01-GIRAFA.jpg',],
        'answer' => 0,
    ],
    '2' => [
        'audio' => '02 LLEUGER.wav',
        'images' => ['02-CONTRABAIX.jpg', '02-ESTATUA.jpg', '02-PLOMA.jpg'],
        'answer' => 2,
    ],
    '3' => [
        'audio' => '03 FEIXUC.wav',
        'images' => ['03-FLAUTA.jpg', '03-CONTRABAIX.jpg', '03-VIOLI.jpg'],
        'answer' => 1,
    ],
    '4' => [
        'audio' => '04 CURT.wav',
        'images' => ['04-FLAUTA.jpg', '04-SAX.jpg', '04-TUBA.jpg'],
        'answer' => 0,
    ],
    '5' => [
        'audio' => '05 LLARG.wav',
        'images' => ['05-CABCURT.jpg', '05-CAB LLARG.jpg', '05-CABCURT2.jpg'],
        'answer' => 1,
    ],
    '6' => [
        'audio' => '06 BUID.wav',
        'images' => ['06-GOTBUID.jpg', '06-AMPOLLAPLENA.jpg', '06-TASSAPLENA.jpg'],
        'answer' => 0,
    ],
    '7' => [
        'audio' => '07 ESTRET.wav',
        'images' => ['07-CARRERAMPLE.jpg', '07-CARRERAMPLE2.jpg', '07-CARRERESTRET.jpg'],
        'answer' => 2,
    ],
    '8' => [
        'audio' => '08 AMPLI.wav',
        'images' => ['08-PANTALLAMITJANA.jpg', '08-PANTALLAAMPLA.jpg', '08-PANTALLAPETITA.jpg'],
        'answer' => 1,
    ],
    '9' => [
        'audio' => '09 ALT.wav',
        'images' => ['09-MUNTPETIT.jpg', '09-TORREPETITA.jpg', '09-ALTTORRES.jpg'],
        'answer' => 2,
    ],
    '10' => [
        'audio' => '10 PLE.wav',
        'images' => ['10-CAPGENT.jpg', '10-ESTADIPLE.jpg', '10-POCAGENT.jpg'],
        'answer' => 1,
    ],
];

@endphp

@extends('layouts.exercice-qcm-son-image', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
