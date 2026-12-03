@php

$level = 5;
$index = 8;
$name = 'Parc dels Camps Elisis';

$exercices = [
    '1' => [
        'audio' => '05H01.wav',
        'images' => ['01-DIT.jpg', '01-CAP.jpg'],
        'answer' => 0,
    ],
    '2' => [
        'audio' => '05H02.wav',
        'images' => ['02-CAP BONY.jpg', '02-PEU.jpg'],
        'answer' => 1,
    ],
    '3' => [
        'audio' => '05H03.wav',
        'images' => ['03-BRAÇ.jpg', '03-CROSSES.jpg'],
        'answer' => 0,
    ],
    '4' => [
        'audio' => '05H04.wav',
        'images' => ['04-CAP BONY.jpg', '04-MALDECAP.jpg'],
        'answer' => 0,
    ],
    '5' => [
        'audio' => '05H05.wav',
        'images' => ['05-FEBRE.jpg', '05-PINCES.jpg'],
        'answer' => 1,
    ],
    '6' => [
        'audio' => '05H06.wav',
        'images' => ['06-ESTOMAC.jpg', '06-LUMBAGO.jpg'],
        'answer' => 1,
    ],
    '7' => [
        'audio' => '05H07.wav',
        'images' => ['07-GENOLLS.jpg', '07-REFREDAT.jpg'],
        'answer' => 0,
    ],
    '8' => [
        'audio' => '05H08.wav',
        'images' => ['08-PERFUSIO.jpg', '08-ESPATLLA.jpg'],
        'answer' => 1,
    ],
    '9' => [
        'audio' => '05H09.wav',
        'images' => ['09-WC.jpg', '09-REFREDAT.jpg'],
        'answer' => 1,
    ],
    '10' => [
        'audio' => '05H10.wav',
        'images' => ['10-FEBRE.jpg', '10-ULL PLORA.jpg'],
        'answer' => 0,
    ],
    '11' => [
        'audio' => '05H11.wav',
        'images' => ['11-BRAC GUIX.jpg', '11-ESTOMAC.jpg'],
        'answer' => 1,
    ],
    '12' => [
        'audio' => '05H12.wav',
        'images' => ['12-ESPATLLA.jpg', '12-BENA.jpg'],
        'answer' => 0,
    ],
];

@endphp

@extends('layouts.exercice-qcm-son-image', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
