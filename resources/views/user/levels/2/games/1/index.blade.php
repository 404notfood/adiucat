@php

$level = 2;
$index = 1;

$name = 'Eivissa';

$exercices = [
    '1' => [
        'image' => '1.jpg',
        'questions' => ['Ocell', 'Platja', 'Plaça'],
        'answer' => 1,
    ],
    '2' => [
        'image' => '2.jpg',
        'questions' => ['Illa', 'Ull', 'Platja'],
        'answer' => 0,
    ],
    '3' => [
        'image' => '3.jpg',
        'questions' => ['Núvol', 'Sol', 'Estrella'],
        'answer' => 2,
    ],
    '4' => [
        'image' => '4.jpg',
        'questions' => ['Estrella', 'Lluna', 'Illa'],
        'answer' => 1,
    ],
    '5' => [
        'image' => '5.jpg',
        'questions' => ['Pera', 'Platja', 'Pluja'],
        'answer' => 2,
    ],
    '6' => [
        'image' => '6.jpg',
        'questions' => ['Cap', 'Barret', 'Parasol'],
        'answer' => 1,
    ],
    '7' => [
        'image' => '7.jpg',
        'questions' => ['Banyador', 'Pantalons', 'Calces'],
        'answer' => 0,
    ],
    '8' => [
        'image' => '8.jpg',
        'questions' => ['Pluja', 'Dutxa', 'Cotxe'],
        'answer' => 1,
    ],
    '9' => [
        'image' => '9.jpg',
        'questions' => ['Gel', 'Gelat', 'Iglú'],
        'answer' => 1,
    ],
    '10' => [
        'image' => '10.jpg',
        'questions' => ['Cabirol', 'Cobert', 'Concert'],
        'answer' => 2,
    ],
    '11' => [
        'image' => '11.jpg',
        'questions' => ['Postal', 'Portal', 'Correu'],
        'answer' => 0,
    ],
    '12' => [
        'image' => '12.jpg',
        'questions' => ['Paraigua', 'Parasol', 'Barret'],
        'answer' => 1,
    ],
];

@endphp

@extends('layouts.exercice-qcm-image-texte', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
