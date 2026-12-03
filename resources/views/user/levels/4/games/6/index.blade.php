@php
$level = 4;
$index = 6;

$name = 'Espai Tabacalera';

$exercices = [
    '1' => [
        'audio' => '09 EL METGE.wav',
        'questions' => ["Redacta una recepta", "Fa missa", "Fabrica espelmes"],
        'answer' => 0,
    ],
    '2' => [
        'audio' => 'LA INFERMERA.wav',
        'questions' => ["Cria animals","Fa injeccions","Vigila els presoners"],
        'answer' => 1,
    ],
    '3' => [
        'audio' => '05 EL MESTRE.wav',
        'questions' => ["fabrica barques","fabrica vestits","educa la mainada"],
        'answer' => 2,
    ],
    '4' => [
        'audio' => 'LA PERRUQUERA.wav',
        'questions' => ["ven ocells tropicals","fa petar la xerrada","fa un bonic pentinat"],
        'answer' => 2,
    ],
    '5' => [
        'audio' => '02 EL CAMBRER.wav',
        'questions' => ["serveix plats i begudes","és mal carat i repotega","neteja les habitacions"],
        'answer' => 0,
    ],
    '6' => [
        'audio' => '04 ADVOCAT.wav',
        'questions' => ["treballa a l’hort","treballa al tribunal","treballa quan li rota"],
        'answer' => 1,
    ],
    '7' => [
        'audio' => '13 EL FORNER.wav',
        'questions' => ["fabrica forns","fabrica pa","edita llibres"],
        'answer' => 1,
    ],
    '8' => [
        'audio' => 'LA CARTERA.wav',
        'questions' => ["controla la Borsa","redacta cartes","distribueix el correu"],
        'answer' => 2,
    ],
    '9' => [
        'audio' => '01 EL TREBALLADOR.wav',
        'questions' => ["viu de les rendes","treballa per un amo","balla molt"],
        'answer' => 1,
    ],
    '10' => [
        'audio' => '15 EMPRESARI.wav',
        'questions' => ["dirigeix una empresa","controla les empreses","sempre arriba tard"],
        'answer' => 0,
    ],
];
@endphp

@extends('layouts.exercice-qcm-son-texte',array('exercices' => $exercices, 'level' => $level, 'index' => $index,
'name' =>$name, 'step' => $index))
