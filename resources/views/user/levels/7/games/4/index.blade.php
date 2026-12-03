@php

$level = 7;
$index = 4;
$name = 'Casa Batlló';

$exercices = [
    '01' => [
        'text' => 'Heu de visitar la Sagrada Família, l’obra més grandiosa del genial arquitecte _TROU_.',
        'answers' => ['Salvador Dalí', 'Antoni Gaudí', 'Joan Miró'],
        'answer' => 1,
    ],
    '02' => [
        'text' => 'Si baixeu les _TROU_, arribareu al Passeig Marítim.',
        'answers' => ['avingudes', 'persianes', 'rambles'],
        'answer' => 2,
    ],
    '03' => [
        'text' => 'Per arribar a Montjuïc, t’aconsello prendre el _TROU_; bé, si no tens vertigen!',
        'answers' => ['telefèric', 'tren', 'burro'],
        'answer' => 0,
    ],
    '04' => [
        'text' => 'Ja tinc bitllets pel concert d’aquesta nit. Ens trobem davant del _TROU_ a les 22h.',
        'answers' => ['tibidabo', 'òpera', 'palau de la música'],
        'answer' => 2,
    ],
    '05' => [
        'text' => 'Has de veure l’Hospital Sant Pau, és un conjunt _TROU_, construït entre 1902 i 1930.',
        'answers' => ['romànic', 'prehistòric', 'modernista'],
        'answer' => 2,
    ],
    '06' => [
        'text' => 'Després de dinar, prendré _TROU_, un cafè amb un núvol de llet.',
        'answers' => ['un croissant', 'un conyac', 'un tallat'],
        'answer' => 2,
    ],
    '07' => [
        'text' => 'Sota el Museu del Born, hi ha les _TROU_ del barri destruït arran del setge del 1714. ',
        'answers' => ['ruïnes', 'músiques', 'flors'],
        'answer' => 0,
    ],
    '08' => [
        'text' => 'Aquí és Plaça Catalunya. Sempre plena de _TROU_ que s’esperen que els alimentis.',
        'answers' => ['guàrdies civils', 'coloms', 'polítics'],
        'answer' => 1,
    ],
    '09' => [
        'text' => 'Jo vull anar a veure l’estàtua de _TROU_, l’heroi mític de la resistència del 1714.',
        'answers' => ['Che Guevara', 'Jaume Primer', 'Rafael Casanova'],
        'answer' => 2,
    ],
    '10' => [
        'text' => '«Barcelona és bona quan la bossa _TROU_.»',
        'answers' => ['sona ', 'és plena', 'pesa'],
        'answer' => 0,
    ],
    '11' => [
        'text' => 'I ara, per arribar al Parc Güell, farem l’últim tros del trajecte amb el _TROU_.',
        'answers' => ['tramvia blau', 'gripau blau', 'taxi blau'],
        'answer' => 0,
    ],
    '12' => [
        'text' => 'Per sopar, anirem al Poble Sec, pel carrer Blai, i menjarem _TROU_.',
        'answers' => ['drassanes', 'encants', 'tapes'],
        'answer' => 2,
    ],
    '13' => [
        'text' => 'M’encanta Sant Jordi! Quina festa! Totes aquestes parades de _TROU_! I les roses! ',
        'answers' => ['autobusos', 'llibres', ' peixos'],
        'answer' => 1,
    ],
    '14' => [
        'text' => 'Entrem al Parlament de Catalunya? Home, és obert al públic només _TROU_, a l’ocasió de la Diada, la Festa nacional de Catalunya.',
        'answers' => ['el 23 d’abril', 'el 23 de juny', 'l’11 de setembre'],
        'answer' => 2,
    ],
];

@endphp

@extends('layouts.exercice-qcm-texte-texte', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
