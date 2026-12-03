@php

$level = 6;
$index = 4;
$name = 'PUIGCERDÀ';

$exercices = [
    '01' => [
        'image' => 'PANELL01.jpg',
        'questions' => ['RUSSELLÓ', 'ROSSELLÓ', 'ROSSELLÒ'],
        'answer' => 1,
    ],
    '02' => [
        'image' => 'PANELL02.jpg',
        'questions' => ['CANTE_RANE', 'CANT-TARRANA', 'CANTA-RANA'],
        'answer' => 2,
    ],
    '03' => [
        'image' => 'PANELL03.jpg',
        'questions' => ['L’AGULLA DE LA MAR', 'LA GULLA DE LA MAR', 'L’AGULLE DE LA MAR'],
        'answer' => 0,
    ],
    '04' => [
        'image' => 'PANELL04.jpg',
        'questions' => ['LA VULA', 'LA BULE', 'LA BULA'],
        'answer' => 2,
    ],
    '05' => [
        'image' => 'PANELL05.jpg',
        'questions' => ['ROCA GELERA', 'ROQUE GELÈRE', 'ROC AGELERA'],
        'answer' => 0,
    ],
    '06' => [
        'image' => 'PANELL06.jpg',
        'questions' => ['LAS ESCOUMAS', 'LES ESCOMES', 'LES ASCOMES'],
        'answer' => 1,
    ],
    '07' => [
        'image' => 'PANELL07.jpg',
        'questions' => ['PIC DE LA SOQUE', 'PIC DE LA SUCA', 'PIC DE LA SOCA'],
        'answer' => 2,
    ],
    '08' => [
        'image' => 'PANELL08.jpg',
        'questions' => ['LES OLIVEDES', 'LAS OLIVEDAS', 'LES OULIVEDES'],
        'answer' => 0,
    ],
    '09' => [
        'image' => 'PANELL09.jpg',
        'questions' => ['L’ABERNOZA', 'LA VERNOSA', 'LA VERNOUZE'],
        'answer' => 1,
    ],
    '10' => [
        'image' => 'PANELL10.jpeg',
        'questions' => ['EL VOLÓ', 'EL VÒLO', 'EL BOLÓ'],
        'answer' => 0,
    ],
];

@endphp

@extends('layouts.exercice-qcm-image-texte',array('exercices' => $exercices, 'level' => $level, 'index' => $index,
'name' => $name, 'step' => $index))
