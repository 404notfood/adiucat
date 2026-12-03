@php

$level = 7;
$index = 3;
$name = 'Caixa Fòrum';

$exercices = [
    '01' => [
        'audio' => '01.wav',
        'questions' => ['Amb quina proporció els nord-catalans reclamen més català a les escoles?', 'Més de 50 per cent', 'Més de 70 per cent', 'Més de 85 per cent'],
        'answer' => 2,
    ],
    '02' => [
        'audio' => '01.wav',
        'questions' => ['A quantes escoles de Catalunya Nord s’imparteixen hores d’ensenyament en català?', '17', '47', '77'],
        'answer' => 2,
    ],
    '03' => [
        'audio' => '02.wav',
        'questions' => ['Amb què s’alimenten els macacs, vora mar?', 'Musclos', 'Turistes', 'Cloïsses'],
        'answer' => 3,
    ],
    '04' => [
        'audio' => '02.wav',
        'questions' => ['Si vull veure aquesta exposició, hi he d’anar... .', 'quan vull, és a l’exterior', 'de les 10h a les 18h', 'de dia, el matí, i de nit, de 22h a les tres de la matinada'],
        'answer' => 1,
    ],
    '05' => [
        'audio' => '03.wav',
        'questions' => ['A quins països s’ha format el coreògraf responsable del ballet?', 'A Amèrica, Bèlgica, Alemanya i Anglaterra', 'A Bèlgica, Alemanya i Anglaterra', 'A França (Tolosa), Bèlgica, Alemanya i Anglaterra'],
        'answer' => 1,
    ],
    '06' => [
        'audio' => '03.wav',
        'questions' => ['Quants ballarins participen al ballet?', 'Mitja dotzena', 'Una vintena', 'Una seixantena'],
        'answer' => 2,
    ],
    '07' => [
        'audio' => '04.wav',
        'questions' => ['La Josefina Matamoros és... .', 'la directora del Museu d’art modern de Ceret', 'l’ex de la directora del Museu d’art modern de Ceret', 'L’ex-directora del Museu d’art modern de Ceret'],
        'answer' => 3,
    ],
    '08' => [
        'audio' => '04.wav',
        'questions' => ['La Josefina Matamoros donarà una conferència a... .', 'Cadaquès', 'Ceret', 'Cotlliure'],
        'answer' => 3,
    ],
    '09' => [
        'audio' => '05.wav',
        'questions' => ['Si vull escoltar un concert de jazz, hi aniré... .', 'el 9 d’agost', 'el dijous 19 d’agost', 'el 14 d’agost'],
        'answer' => 1,
    ],
    '10' => [
        'audio' => '05.wav',
        'questions' => ['La Guingueta d’Hix ha perdut el nom amb l’annexió al reialme de França. Li diuen... .', 'Bourg-Madame', 'Amélie les Bains', 'Mont-Louis'],
        'answer' => 1,
    ],
];

@endphp

@extends('layouts.exercice-qcm-son-texte-question', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
