@php

$level = 6;
$index = 8;
$name = 'Olot';

$exercices = [
    '01' => [
        'audio' => '6H01.wav',
        'questions' => ['la llet', 'el motlle', 'pelar'],
        'answer' => 0,
    ],
    '02' => [
        'audio' => '6H02.wav',
        'questions' => ['la carn', 'ovella', 'triturar'],
        'answer' => 0,
    ],
    '03' => [
        'audio' => '6H03.wav',
        'questions' => ['all i ceba', 'rossets', 'barrejar'],
        'answer' => 0,
    ],
    '04' => [
        'audio' => '6H04.wav',
        'questions' => ['la paella', 'la palla', 'la graella'],
        'answer' => 0,
    ],
    '05' => [
        'audio' => '6H05.wav',
        'questions' => ['la molla de pa', 'el motlle de pa', 'mullar el pa'],
        'answer' => 0,
    ],
    '06' => [
        'audio' => '6H06.wav',
        'questions' => ['sal i pebre', 'oli i vinagre', 'piment i canyella'],
        'answer' => 0,
    ],
    '07' => [
        'audio' => '6H07.wav',
        'questions' => ['el vi', 'l’avi', 'cal tastar'],
        'answer' => 0,
    ],
    '08' => [
        'audio' => '6H08.wav',
        'questions' => ['les rodanxes', 'cal pesar', 'cal remenar'],
        'answer' => 0,
    ],
    '09' => [
        'audio' => '6H09.wav',
        'questions' => ['el farciment', 'cal pelar', 'el guarniment'],
        'answer' => 0,
    ],
    '10' => [
        'audio' => '6H10.wav',
        'questions' => ['les clares d’ou', 'Els rovells d’ou', 'batre les patates'],
        'answer' => 0,
    ],
    '11' => [
        'audio' => '6H11.wav',
        'questions' => ['l’oli', 'ous sencers', 'cal afegir'],
        'answer' => 0,
    ],
];

@endphp

@extends('layouts.exercice-qcm-son-texte', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
