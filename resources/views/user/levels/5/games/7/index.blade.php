@php

$level = 5;
$index = 7;
$name = 'Mercat de Pardinyes';

$exercices = [
    '1' => [
        'text' => 'Lleida està situada en un territori conegut com _TROU_.',
        'answers' => ['el desert', 'la Terraferma', 'el Far West'],
        'answer' => 1,
    ],
    '2' => [
        'text' => 'El monument més emblemàtic i representatiu de la ciutat és _TROU_.',
        'answers' => ['La Seu Vella', 'La Catedral', 'L’església de Sant Llorenç'],
        'answer' => 0,
    ],
    '3' => [
        'text' => 'L’àpat per excel·lència de les terres lleidatanes és _TROU_.',
        'answers' => ['la calçotada', 'la caragolada', 'la xocolatada'],
        'answer' => 1,
    ],
    '4' => [
        'text' => 'El riu que travessa la ciutat es diu _TROU_.',
        'answers' => ['Segre', 'Magre', 'Negre'],
        'answer' => 0,
    ],
    '5' => [
        'text' => 'L’ajuntament de Lleida té un nom particular. Quin?',
        'answers' => ['La Casa de la Vila', 'El Síndic', 'La Paeria'],
        'answer' => 2,
    ],
    '6' => [
        'text' => 'Com es diu el drac que es passeja durant les desfilades populars?',
        'answers' => ['Lo Marraco', 'Lo Babau', 'Lo Dragó'],
        'answer' => 0,
    ],
    '7' => [
        'text' => 'Quina és la festa gastronòmica més emblemàtica de Lleida?',
        'answers' => ['La Fira de la Carxofa marítima', 'El Certamen de l’espàrrec silvestre', 'L’Aplec del Caragol'],
        'answer' => 2,
    ],
    '8' => [
        'text' => 'Si a Barcelona en diuen ‘botifarra’ a Lleida se’n diu _TROU_.',
        'answers' => ['llangonissa', 'salsitxa', 'xoricet'],
        'answer' => 0,
    ],
    '9' => [
        'text' => 'Al mes de setembre es celebra la Fira Agrícola més important de Catalunya. Com s’anomena?',
        'answers' => ['Fira de Santa Forca', 'Fira de Sant Miquel', 'Fira de Sant Tractor'],
        'answer' => 1,
    ],
    '10' => [
        'text' => 'Com es deia el compositor i pianista lleidatà més reconegut?',
        'answers' => ['Marc Toldrà', 'Salvador Vinyes', 'Enric Granados'],
        'answer' => 2,
    ],
];

@endphp

@extends("layouts.exercice-qcm-texte-texte",array("exercices" => $exercices, "level" => $level, "index" => $index,
"name" => $name, 'step' => $index))
