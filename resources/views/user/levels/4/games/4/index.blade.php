@php
$level = 4;
$index = 4;
$name = 'Circ Romà';

$exercices = [
    [
        'text' => "Cal que t'aturis si veus un _TROU_ vermell.",
        'answers' => ['semàfor', 'cartell', 'insecte'],
        'answer' => 0,
    ],

    [
        'text' => 'Al centre de la ciutat, hi trobem _TROU_.',
        'answers' => ['autopistes', 'zones per a vianants', 'pas res'],
        'answer' => 1,
    ],

    [
        'text' => 'El passeig marítim és un espai _TROU_ del mar.',
        'answers' => ['lluny', 'dins', 'a la vora'],
        'answer' => 2,
    ],

    [
        'text' => "El museu és a prop. S'hi pot anar _TROU_.",
        'answers' => ['amb el peu', 'a peu', 'a mà'],
        'answer' => 1,
    ],

    [
        'text' => 'Al bus, guarda sempre el bitllet _TROU_, per si et controlen.',
        'answers' => ['a mà', 'a peu', 'a la boca'],
        'answer' => 0,
    ],

    [
        'text' => 'Camina per la _TROU_, és més segur.',
        'answers' => ['carretera', 'bicicleta', 'vorera'],
        'answer' => 2,
    ],

    [
        'text' => 'Si aparques al carrer, posa diners al _TROU_.',
        'answers' => ['parquímetre', 'semàfor', 'banc'],
        'answer' => 0,
    ],

    [
        'text' => "Quin mitjà de transport t'agrada més? El metro o el _TROU_ ?",
        'answers' => ['votura', 'tramvia', 'bicicleta'],
        'answer' => 1,
    ],

    [
        'text' => "Què prefereixes, el tren o l'_TROU_ ?",
        'answers' => ['avió', 'tramvia', 'moto'],
        'answer' => 0,
    ],

    [
        'text' => "Al parc, l'aigua de les _TROU_ refresca l'aire.",
        'answers' => ['fanals', 'arbres', 'fonts'],
        'answer' => 2,
    ],

    [
        'text' => "Passejar a l'ombra dels _TROU_ és molt agradable.",
        'answers' => ['arbres', 'fonts', 'fanals'],
        'answer' => 0,
    ],

    [
        'text' => "M'encanten els _TROU_ estrets del centre de la ciutat.",
        'answers' => ['carrerons', 'túnels', 'camins'],
        'answer' => 0,
    ],

    [
        'text' => "Els _TROU_ il·luminen l'avinguda.",
        'answers' => ['semàfors', 'fanals', 'núvols'],
        'answer' => 1,
    ],
];
@endphp

@extends('layouts.exercice-qcm-texte-texte', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
