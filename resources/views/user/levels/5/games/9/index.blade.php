@php

$level = 5;
$index = 9;
$name = 'Palau de la Paeria';

$exercices = [
    '01' => [
        'text' => ' A quina hora comença la peŀli? És llarga? _TROU_ acaba?',
        'answers' => ['Quan', 'Com', 'On'],
        'answer' => 0,
    ],
    '02' => [
        'text' => 'Quan era petita venia  _TROU_ a jugar aquí sobre aquesta plaça. Cada dia!',
        'answers' => ['després', 'sempre', 'mai'],
        'answer' => 1,
    ],
    '03' => [
        'text' => 'Ara mateix és tancat. Torneu més _TROU_ a partir de les 14h, segur que haurà obert.',
        'answers' => ['sovint', 'tard', 'abans'],
        'answer' => 1,
    ],
    '04' => [
        'text' => 'Tot primer barreges sucre i ous. _TROU_ afegeixes la farina.',
        'answers' => ['Després', 'Mai', 'Abans'],
        'answer' => 0,
    ],
    '05' => [
        'text' => 'És la primera vegada que visito la catedral. No havia vingut _TROU_ abans.',
        'answers' => ['llavors', 'ara', 'mai'],
        'answer' => 2,
    ],
    '06' => [
        'text' => 'No t’he pogut telefonar _TROU_, no hi havia manera de carregar el mòbil.',
        'answers' => ['abans', 'aleshores', 'sempre'],
        'answer' => 0,
    ],
    '07' => [
        'text' => 'Aquest guia és genial. Per cada ocasió troba una anècdota o una llegenda. Iŀlustra _TROU_ les seves explicacions amb una historieta.',
        'answers' => ['mai', 'sempre', 'ara'],
        'answer' => 1,
    ],
    '08' => [
        'text' => 'No barregeu _TROU_ el llevat amb llet massa calenta! El matareu!',
        'answers' => ['aviat', 'mai', 'sovint'],
        'answer' => 1,
    ],
    '09' => [
        'text' => 'No corris, dona! Mon pare _TROU_ ho deia: «hi ha més temps que vida».',
        'answers' => ['sempre', 'ara', 'demà'],
        'answer' => 0,
    ],
    '10' => [
        'text' => 'Falten 5 minuts. No pateixis, arribarà _TROU_.',
        'answers' => ['sempre', 'sovint', 'aviat'],
        'answer' => 2,
    ],
    '11' => [
        'text' => 'Demà comencen les rebaixes. Ja ens podem aixecar d’ _TROU_ si volem trobar alguna ganga.',
        'answers' => ['hora', 'ara', 'mai'],
        'answer' => 0,
    ],
    '12' => [
        'text' => 'El comissari obrí la porta i _TROU_, darrere el despatx, descobrí el cadàver.',
        'answers' => ['sempre', 'llavors ', 'quan'],
        'answer' => 1,
    ],
    '13' => [
        'text' => 'Quan la salsa bull, hi tires els ous batuts i tot _TROU_ remenes molt fort.',
        'answers' => ['seguit', 'ara', 'aleshores'],
        'answer' => 0,
    ],
    '14' => [
        'text' => 'He endreçat tota la roba d’hivern. _TROU_ toca sortir les camisetes i les samarretes.',
        'answers' => ['Mai', 'Ara', 'Sovint'],
        'answer' => 1,
    ],
    '15' => [
        'text' => 'Hi passo _TROU_ a veure els pares, cada dos dies.',
        'answers' => ['aviat', 'llavors', 'sovint'],
        'answer' => 2,
    ],
];

@endphp

@extends("layouts.exercice-qcm-texte-texte",array("exercices" => $exercices, "level" => $level, "index" => $index,
"name" => $name, 'step' => $index))
