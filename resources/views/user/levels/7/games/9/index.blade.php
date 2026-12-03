@php

$level = 7;
$index = 9;
$name = 'Platja de la Barceloneta';

$exercices = [
    '01' => [
        'text' => 'Bon dia, hem reservat una ............ per sis persones.',
        'audios' => ['CADIRA.wav', 'TAULA.wav', 'MENU.wav'],
        'answer' => 1,
    ],
    '02' => [
        'text' => 'Jo prendré sucre amb el cafè. Me portareu una ............ sisplau.',
        'audios' => ['FORQUILLA.wav', 'CARTA.wav', 'CULLERA.wav'],
        'answer' => 2,
    ],
    '03' => [
        'text' => 'Tinc una taula que s’acaba d’alliberar en terrassa. Ara us porto els .........',
        'audios' => ['COBERTS.wav', 'LAVABOS.wav', 'PLAT.wav'],
        'answer' => 0,
    ],
    '04' => [
        'text' => 'Teniu una ............ alta per al nen?',
        'audios' => ['CADIRA.wav', 'CARTA.wav', 'FORQUILLA.wav'],
        'answer' => 0,
    ],
    '05' => [
        'text' => 'Me voldria rentar les mans. On són els ......... sisplau ?',
        'audios' => ['COBERTS.wav', 'LAVABOS.wav', 'GANIVET.wav'],
        'answer' => 1,
    ],
    '06' => [
        'text' => 'L’entrecot a la Llosa, és per a qui? Ara us porto un ......... per la carn.',
        'audios' => ['MENU.wav', 'PLAT.wav', 'GANIVET.wav'],
        'answer' => 2,
    ],
    '07' => [
        'text' => 'Realment tot molt bo! Penseu a felicitar el ........... de part nostra.',
        'audios' => ['CUINER.wav', 'MENU.wav', 'GANIVET.wav'],
        'answer' => 0,
    ],
    '08' => [
        'text' => 'No he vist la ....... , quin és el plat del dia?',
        'audios' => ['TOVALLOLA.wav', 'CARTA.wav', 'FORQUILLA.wav'],
        'answer' => 1,
    ],
    '09' => [
        'text' => 'Finalment som 7 per dinar, podem afegir una ......... ?',
        'audios' => ['PLAT.wav', 'CULLERA.wav', 'CADIRA.wav'],
        'answer' => 2,
    ],
];

@endphp

@extends('layouts.exercice-qcm-texte-son', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
