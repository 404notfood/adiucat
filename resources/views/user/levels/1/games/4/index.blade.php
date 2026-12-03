@php
$level = 1;
$index = 4;
$name = 'Argelers';

$exercices = [
    '1' => [
        'answers' => ['restaurant', 'hamburgueseria', 'cafeteria', 'hospital'],
        'answer' => 3,
    ],

    '2' => [
        'answers' => ['paella', 'fideuà', 'platja', 'crema catalana'],
        'answer' => 2,
    ],

    '3' => [
        'answers' => ['cervesa', 'sal', 'aigua', 'vi'],
        'answer' => 1,
    ],

    '4' => [
        'answers' => ['autobús', 'turista', 'camió', 'avió'],
        'answer' => 1,
    ],

    '5' => [
        'answers' => ['museu', 'exposició', 'art', 'pebre'],
        'answer' => 3,
    ],

    '6' => [
        'answers' => ['càmping', 'alberg', 'autopista', 'hotel'],
        'answer' => 2,
    ],

    '7' => [
        'answers' => ['muntanya', 'platja', 'riu', 'paperera'],
        'answer' => 3,
    ],

    '8' => [
        'answers' => ['boca', 'carrer', 'avinguda', 'plaça'],
        'answer' => 0,
    ],

    '9' => [
        'answers' => ['mare', 'pare', 'germans', 'flors'],
        'answer' => 3,
    ],
];
@endphp

@extends('layouts.exercice-qcm-intrus',array('exercices' => $exercices, 'level' => $level, 'index' => $index,
'name' =>$name, 'step' => $index))
