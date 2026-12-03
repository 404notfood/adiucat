@php

$level = 7;
$index = 1;
$name = 'Estació de Sants';

$exercices = [
    '01' => [
        'audio' => '01.wav',
        'questions' => ['Quan se celebrarà el segon camp de treball al massís del Canigó?', 'Els 7 i 8 de juliol', 'Els 17 i 18 de juliol', 'Els 27 i 28 de juliol'],
        'answer' => 2,
    ],
    '02' => [
        'audio' => '01.wav',
        'questions' => ['A quina hora ens trobarem?', 'A les 8h30', 'A les 9h30', 'A dos quarts de 19'],
        'answer' => 1,
    ],
    '03' => [
        'audio' => '02.wav',
        'questions' => ['Quin dia celebraran el seu aniversari?', 'El 3 de setembre', 'El 3 de novembre', 'El 13 de novembre'],
        'answer' => 2,
    ],
    '04' => [
        'audio' => '02.wav',
        'questions' => ['A quina hora faran el concert a l’església?', 'A les 10h00', 'A les 12h30', 'A les 15h'],
        'answer' => 1,
    ],
    '05' => [
        'audio' => '03.wav',
        'questions' => ['“Sonen les cançonetes” és un taller familiar per a mainatges fins a... .', '3 anys', '13 anys', 'sense límit d’edat'],
        'answer' => 1,
    ],
    '06' => [
        'audio' => '03.wav',
        'questions' => ['Me cal reservar telefonant al ', '04 68 72 38 60', '04 68 62 38 70', '04 68 62 38 60'],
        'answer' => 3,
    ],
    '07' => [
        'audio' => '04.wav',
        'questions' => ['Per quin sant Vallcebollera celebra Festa Major?', 'Per Santa Maria', 'Per Sant Feliu', 'Per Sant Martí'],
        'answer' => 2,
    ],
    '08' => [
        'audio' => '04.wav',
        'questions' => ['Quin cantant assegurarà l’animació amb cançons catalanes?', 'Pere Cristià', 'KêFas Fêliks', 'Eric el Català'],
        'answer' => 3,
    ],
];

@endphp

@extends('layouts.exercice-qcm-son-texte-question', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
