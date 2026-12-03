@php

$level = 1;
$index = 3;

$name = 'Ceret';

$exercices = [
    '1' => [
        'text' => 'Cada dia, me desperti a les 7:00 del _TROU_',
        'answers' => ['MATÍ', 'MIGDIA'],
        'answer' => 0,
    ],
    '2' => [
        'text' => "A les _TROU_ prepari el cafè i l'esmorzar.",
        'answers' => ['7:30', '16:00'],
        'answer' => 0,
    ],
    '3' => [
        'text' => 'Comenci _TROU_ sortint a caminar amb el meu ca que se diu Boira.',
        'answers' => ['EL DIA', 'LA NIT'],
        'answer' => 0,
    ],
    '4' => [
        'text' => 'A les _TROU_ del matí vaig cap a la feina.',
        'answers' => ['8:45', '20:15  '],
        'answer' => 0,
    ],
    '5' => [
        'text' => 'Jo treballi de cuiner, cada migdia prepari _TROU_ per 30 persones.',
        'answers' => ['EL DINAR', 'L’ESPERTINAR'],
        'answer' => 0,
    ],
    '6' => [
        'text' => 'El migdia, els clients arriben al voltant de les _TROU_.',
        'answers' => ['13:00', '17:00'],
        'answer' => 0,
    ],
    '7' => [
        'text' => 'A les _TROU_ de la tarda, després del servei torni a casa a peu.',
        'answers' => ['10:00', '15:00'],
        'answer' => 1,
    ],
    '8' => [
        'text' => 'Cada _TROU_ al restaurant hi ha un menú especial per sopar.',
        'answers' => ['VESPRE', 'MIGDIA'],
        'answer' => 0,
    ],
];
@endphp

@extends('layouts.exercice-qcm-texte-texte',array('exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' =>
$name, 'step' => $index))
