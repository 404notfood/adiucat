@php
$level = 2;
$index = 3;
$name = 'Cabrera';

$exercices = [
    '1' => [
        'text' => 'Anem fins al far. Pren-te _TROU_ jersei, hi pot fer vent.',
        'answers' => ['EL', 'LA'],
        'answer' => 0,
    ],

    '2' => [
        'text' => 'Treu-te _TROU_ samarreta, bronzejaràs.',
        'answers' => ['EL', 'LA'],
        'answer' => 1,
    ],

    '3' => [
        'text' => 'Em guardo _TROU_ sostenidors, no vull ensenyar les tetes.',
        'answers' => ['ELS', 'LES'],
        'answer' => 0,
    ],

    '4' => [
        'text' => 'Em deixaran entrar a la discoteca amb _TROU_ banyador?',
        'answers' => ['EL', 'LA'],
        'answer' => 0,
    ],

    '5' => [
        'text' => 'T’has de planxar _TROU_ camisa per anar a sopar.',
        'answers' => ['EL', 'LA'],
        'answer' => 1,
    ],

    '6' => [
        'text' => 'Com vols _TROU_ cervesa? Fresqueta o ben gelada?',
        'answers' => ['EL', 'LA'],
        'answer' => 1,
    ],

    '7' => [
        'text' => 'Per a qui _TROU_ fusta d’embotits?',
        'answers' => ['EL', 'LA'],
        'answer' => 1,
    ],

    '8' => [
        'text' => 'Qui es cuida de _TROU_ obertura del bar?',
        'answers' => ['LA', 'L’'],
        'answer' => 1,
    ],

    '9' => [
        'text' => 'No he vist ningú beure amb _TROU_ porró aquí.',
        'answers' => ['EL', 'LA'],
        'answer' => 0,
    ],

    '10' => [
        'text' => 'He menjat massa, em cal descordar _TROU_ pantalons.',
        'answers' => ['ELS', 'LES'],
        'answer' => 0,
    ],

    '11' => [
        'text' => '_TROU_ ecosistema mediterrani pateix de la turistificació.',
        'answers' => ['L’', 'EL'],
        'answer' => 0,
    ],

    '12' => [
        'text' => 'Tinc _TROU_ sabates plenes de sorra.',
        'answers' => ['ELS ', 'LES'],
        'answer' => 1,
    ],

    '13' => [
        'text' => 'A quina hora obre _TROU_ escola de vela?',
        'answers' => ['LA', 'L’'],
        'answer' => 1,
    ],
];
@endphp

@extends('layouts.exercice-qcm-texte-texte', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
