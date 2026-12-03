@php

$level = 2;
$index = 6;

$name = 'Palma';

$exercices = [
    '1' => [
        'text' => 'Aquí, de la sorra en diuen _TROU_ arena.',
        'answers' => ['la', 'l’'],
        'answer' => 1,
    ],

    '2' => [
        'text' => 'Primer cal posar _TROU_ oli, després la sal.',
        'answers' => ['el', 'l’'],
        'answer' => 1,
    ],

    '3' => [
        'text' => 'Qui sap fer _TROU_ veritable pa amb oli?',
        'answers' => ['el', 'la'],
        'answer' => 0,
    ],

    '4' => [
        'text' => 'Quina deu ser _TROU_ illa més gran?',
        'answers' => ['la', 'l’'],
        'answer' => 1,
    ],

    '5' => [
        'text' => 'De les Balears, nosaltres en diem _TROU_ illes.',
        'answers' => ['les', 'l’'],
        'answer' => 0,
    ],

    '6' => [
        'text' => '«Es cafè de sa plaça» vol dir «el cafè de _TROU_ plaça».',
        'answers' => ['el', 'la'],
        'answer' => 1,
    ],

    '7' => [
        'text' => 'Aquí _TROU_ article EL es diu ES.',
        'answers' => ['el', 'l’'],
        'answer' => 1,
    ],

    '8' => [
        'text' => 'Un mallorquí diria « compra _TROU_ pa».',
        'answers' => ['es', 'sa'],
        'answer' => 0,
    ],

    '9' => [
        'text' => 'A mi m’encanta _TROU_ sobrassada.',
        'answers' => ['la', 'les'],
        'answer' => 0,
    ],

    '10' => [
        'text' => 'Les olives són de Mallorca, _TROU_ ametlles també.',
        'answers' => ['els', 'les'],
        'answer' => 1,
    ],

    '11' => [
        'text' => 'No deixis _TROU_ mantega al sol, que es fondrà.',
        'answers' => ['la', 'l’'],
        'answer' => 0,
    ],

    '12' => [
        'text' => 'Com fas coure _TROU_ albergínia? Al forn?',
        'answers' => ['la', 'l’'],
        'answer' => 1,
    ],

    '13' => [
        'text' => 'Per Sant Antoni, _TROU_ empanades de pèsols.',
        'answers' => ['els', 'les'],
        'answer' => 1,
    ],

    '14' => [
        'text' => 'I ara barregem _TROU_ arròs amb les verdures.',
        'answers' => ['el', 'l’'],
        'answer' => 1,
    ],
];

@endphp

@extends('layouts.exercice-qcm-texte-texte', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
