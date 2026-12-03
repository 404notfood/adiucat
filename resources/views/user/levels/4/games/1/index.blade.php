@php
$level = 4;
$index = 1;

$name = 'Ajuntament';

$exercices = [
    '1' => [
        'answers' => ['trencanous' , 'ratllador' , 'llevataps',	'xocolata'],
        'answer' => 3,
    ],

    '2' => [
        'answers' => ['ganivet' , '	gavina' , 'cullera' , 'forquilla'],
        'answer' => 1,
    ],

    '3' => [
        'answers' => ['fideuà' , 'escombra' , 'paella' , 'estofat'],
        'answer' => 1,
    ],

    '4' => [
        'answers' => ['prendré una amanida' , 'jo vull llegir' , 'voldria pollastre' ,	'teniu formatge?'],
        'answer' => 1,
    ],

    '5' => [
        'answers' => ['sopa de lletres' , 'brou' , 'consomé' , 'sopa de farigola'],
        'answer' => 0,
    ],

    '6' => [
        'answers' => ['porró ' , 'ampolla' , 'borratxa' , 'bombeta'],
        'answer' => 3,
    ],

    '7' => [
        'answers' => ['a l’ast' , 'a la planxa' , 'a la brasa' , 'a la mar'],
        'answer' => 3,
    ],

    '8' => [
        'answers' => ['rebost' , 'cava' , 'vi' , 'cervesa'],
        'answer' => 0,
    ],

    '9' => [
        'answers' => ['tallat' , 'orxata' , 'ratafia' , 'sobrassada'],
        'answer' => 3,
    ],

    '10' => [
        'answers' => ['al forn' , 'al guix' , 'fregit' , 'al vapor'],
        'answer' => 1,
    ],

    '11' => [
        'answers' => ['arrebossat' , 'ferrat' , 'bullit' , 'cansat'],
        'answer' => 3,
    ],

    '12' => [
        'answers' => ['trumfes' , '	tòfones' , 'gírgoles' , 'rovellons'],
        'answer' => 0,
    ],
];
@endphp

@extends('layouts.exercice-qcm-intrus',array('exercices' => $exercices, 'level' => $level, 'index' => $index,
'name' =>$name, 'step' => $index))
