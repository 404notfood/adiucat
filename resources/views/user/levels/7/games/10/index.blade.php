@php

$level = 7;
$index = 10;
$name = 'Parc Güell';

$exercices = [
    '01' => [
        'text' => 'Ahir, la meva cosina i jo_TROU_ a visitar el Parc Güell. Ens va encantar !',
        'answers' => ['va anar', 'vam anar ', 'van anar'],
        'answer' => 1,
    ],
    '02' => [
        'text' => 'Les vistes des del Parc Güell _TROU_ espectaculars !',
        'answers' => ['són', 'és', 'som'],
        'answer' => 0,
    ],
    '03' => [
        'text' => "L'estiu passat, vaig escoltar un concert a la Sala Hipòstila. _TROU_ un moment meravellós. ",
        'answers' => ['Vam ser', 'Va ser', 'Vas ser'],
        'answer' => 1,
    ],
    '04' => [
        'text' => "Abans, l'entrada al parc _TROU_ gratuïta. Ara, costa fins a deu euros. ",
        'answers' => ['era', 'és', 'serà'],
        'answer' => 0,
    ],
    '05' => [
        'text' => "La construcció del Parc Güell _TROU_ l'any 1900. ",
        'answers' => ['va acabar', 'va començar', 'va continuar'],
        'answer' => 1,
    ],
    '06' => [
        'text' => 'Els veïns poden entrar al parc a partir de les set del matí. En canvi, les visites turístiques _TROU_ a les nou. ',
        'answers' => ['acaben', 'poden', 'comencen'],
        'answer' => 2,
    ],
    '07' => [
        'text' => 'La zona monumental del Parc Güell és molt famosa arreu del món. Molts directors de cinema hi _TROU_ escenes conegudes. ',
        'answers' => ['van filmar', 'filmaran', 'filmarà'],
        'answer' => 0,
    ],
    '08' => [
        'text' => 'Si tu vols gaudir de les vistes magnífiques del Parc Güell, _TROU_ de pujar fins a dalt de tot. ',
        'answers' => ['vols', 'has', 'han'],
        'answer' => 1,
    ],
    '09' => [
        'text' => 'Quan _TROU_ petit, anava sovint a passejar pel parc amb els meus avis. ',
        'answers' => ['eres', 'érem', 'era'],
        'answer' => 2,
    ],
];

@endphp

@extends('layouts.exercice-qcm-texte-texte', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
