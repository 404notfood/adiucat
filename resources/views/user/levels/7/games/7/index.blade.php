@php

$level = 7;
$index = 7;
$name = 'Palau de la música';

$exercices = [
    '1' => [
        'answers' => ['Teclat ', 'Fitxer', 'Ratolí', 'Pantalla'],
        'answer' => 1,
    ],
    '2' => [
        'answers' => ['Copiar', 'Enganxar', 'Córrer', 'Descarregar'],
        'answer' => 2,
    ],
    '3' => [
        'answers' => ['Disquet', 'Disc Dur', 'Xarxa', 'Llapis De Memòria'],
        'answer' => 2,
    ],
    '4' => [
        'answers' => ['Mòbil', 'Ratolí', 'Teclat', 'Impressora'],
        'answer' => 0,
    ],
    '5' => [
        'answers' => ['Ordinador', 'Tauleta', 'Portàtil', 'Llibreta'],
        'answer' => 3,
    ],
    '6' => [
        'answers' => ['Botó', 'Tecla', 'Finestra', 'Ratolí'],
        'answer' => 2,
    ],
    '7' => [
        'answers' => ['Paperera', 'Fitxer', 'Carpeta', 'Raqueta'],
        'answer' => 3,
    ],
    '8' => [
        'answers' => ['Finestra', 'Cortina', 'Pantalla', 'Pestanya'],
        'answer' => 1,
    ],
    '9' => [
        'answers' => ['Baixar', 'Aparcar', 'Carregar', 'Descarregar'],
        'answer' => 1,
    ],
    '10' => [
        'answers' => ['Esborrar', 'Enviar a la Paperera', 'Compartir', 'Eliminar'],
        'answer' => 2,
    ],
    '11' => [
        'answers' => ['Retallar', 'Enganxar', 'Esborrar', 'Esbrinar'],
        'answer' => 3,
    ],
    '12' => [
        'answers' => ['Retallar', 'Etiquetar', 'Comentar', 'Compartir'],
        'answer' => 0,
    ],
    '13' => [
        'answers' => ['Lloc Web', 'Llar de Foc', 'Núvol', 'Xarxa Social'],
        'answer' => 1,
    ],
    '14' => [
        'answers' => ['Núvol', 'Catifa', 'Pestanya', 'Galeta'],
        'answer' => 1,
    ],
];

@endphp

@extends('layouts.exercice-qcm-intrus', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
