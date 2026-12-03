@php

$level = 5;
$index = 5;
$name = "Camp d'Esports";

$exercices = [
    '1' => [
        'answers' => ['la camisa ', 'el jersei', 'la samarreta', 'el rellotge'],
        'answer' => 3,
    ],
    '2' => [
        'answers' => ['les ulleres', 'la bufanda', 'els guants', 'els mitjons'],
        'answer' => 0,
    ],
    '3' => [
        'answers' => ['els mitjons', 'les sandàlies', 'les xancletes', 'les espardenyes'],
        'answer' => 0,
    ],
    '4' => [
        'answers' => ['la bufanda', 'el biquini', 'el paraigua', 'els guants'],
        'answer' => 1,
    ],
    '5' => [
        'answers' => ['la gavardina ', 'el barret', 'la gorra', 'la caputxa'],
        'answer' => 0,
    ],
    '6' => [
        'answers' => ["l'anell", 'la bufanda', 'el rellotge', 'el guant'],
        'answer' => 1,
    ],
    '7' => [
        'answers' => ["l'abric", 'la bufanda ', 'els guants', 'els calçotets'],
        'answer' => 3,
    ],
    '8' => [
        'answers' => ['el braçalet', 'el collaret', 'la faldilla', 'les arracades'],
        'answer' => 2,
    ],
    '9' => [
        'answers' => ['el xandall ', 'el paraigües', 'les vambes ', 'la dessuadora'],
        'answer' => 1,
    ],
    '10' => [
        'answers' => ['el pijama', 'la bata', 'el barnús', 'la faldilla'],
        'answer' => 3,
    ],
    '11' => [
        'answers' => ['el vestit', "l'anell", 'el rellotge', 'les arracades'],
        'answer' => 0,
    ],
    '12' => [
        'answers' => ['la camisa', 'el vestit', 'les sabates', 'la samarreta'],
        'answer' => 2,
    ],
];

@endphp

@extends('layouts.exercice-qcm-intrus', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
