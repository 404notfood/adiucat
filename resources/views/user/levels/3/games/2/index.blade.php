@php

$level = 3;
$index = 2;

$name = 'Museu Faller';

$exercices = [
    '1' => [
        'text' => 'La visita del Museu Faller m’ha fet comprendre tot l’esperit de les _TROU_ del País Valencià.',
        'answers' => ['falla', 'falles', 'fallas'],
        'answer' => 1,
    ],

    '2' => [
        'text' => 'Me sembla que hi ha 2 _TROU_ fallers, no? Un a València i un a Gandia.',
        'answers' => ['museu', 'museos', 'museus'],
        'answer' => 2,
    ],

    '3' => [
        'text' => 'M’encanten els _TROU_, ells sí que tenen el sentit de la festa!',
        'answers' => ['valencias', 'valencianos', 'valencians'],
        'answer' => 2,
    ],

    '4' => [
        'text' => 'Ja has assistit a les festes de “moros i _TROU_ “ ?',
        'answers' => ['cristians', 'cristianos', 'cristias'],
        'answer' => 0,
    ],

    '5' => [
        'text' => 'Ara, prou museus, vull veure les _TROU_',
        'answers' => ['platges', 'platjes', 'platjas'],
        'answer' => 0,
    ],

    '6' => [
        'text' => 'Estic fomuda, crec que hem fet totes les _TROU_ del centre ciutat!',
        'answers' => ['places', ' plaçes', 'placas'],
        'answer' => 0,
    ],

    '7' => [
        'text' => 'Saps què, ens assentem al bar de la primera _TROU_ que trobem i ens fotem una orxata ben fresca!',
        'answers' => ['placa', 'plaça', 'place'],
        'answer' => 1,
    ],

    '8' => [
        'text' => 'El port és bonic, però on són els llaguts, on són les _TROU_ catalanes ?',
        'answers' => ['barcas', 'barques', 'barces'],
        'answer' => 1,
    ],

    '9' => [
        'text' => 'A quina hora tanquen els _TROU_ ?',
        'answers' => ['albergues', 'alberges', 'albergs'],
        'answer' => 2,
    ],

    '10' => [
        'text' => 'Aquest home és borratxo, no te n’apropis, cerca _TROU_.',
        'answers' => ['bregas', 'breges', 'bregues'],
        'answer' => 2,
    ],

    '11' => [
        'text' => 'A València diuen «les safanòries»  per dir les _TROU_.',
        'answers' => ['pastanagues', 'pastanages', 'pastanagas'],
        'answer' => 0,
    ],

    '12' => [
        'text' => 'Quins records penses comprar per als teus _TROU_ de feina ?',
        'answers' => ['coŀlegues', 'coŀlegas', 'coŀleges'],
        'answer' => 0,
    ],

    '13' => [
        'text' => 'Abans d’entrar al museu, te cal buidar les _TROU_ dels pantalons, que hi ha un portal electrònic.',
        'answers' => ['butxacas', 'butxaces', 'butxaques'],
        'answer' => 2,
    ],

    '14' => [
        'text' => 'Darrera el museu hi ha magnífics _TROU_ amb tarongers.',
        'answers' => ['jardins', 'jardís', 'jardíns'],
        'answer' => 0,
    ],
];

@endphp

@extends('layouts.exercice-qcm-texte-texte', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
