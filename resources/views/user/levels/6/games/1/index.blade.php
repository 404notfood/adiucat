@php

$level = 6;
$index = 1;
$name = "La Seu d'Urgell";

$exercices = [
    '01' => [
        'text' => 'Des dels _TROU_ dominem tota la Cerdanya.',
        'answers' => ['boscos', 'cims', 'rius'],
        'answer' => 1,
    ],
    '02' => [
        'text' => 'Aquells núvols _TROU_ anuncien temporal.',
        'answers' => ['blancs', 'verds', 'negres'],
        'answer' => 2,
    ],
    '03' => [
        'text' => 'Aquestes _TROU_ que veus allà forneixen la llet per fer els iogurts i els formatgets de Cimelait.',
        'answers' => ['vaques', 'baques', 'maques'],
        'answer' => 0,
    ],
    '04' => [
        'text' => 'Al saló  trobareu tota mena de _TROU_ per matar el temps si plou.',
        'answers' => ['rocs', 'jocs ', 'mocs'],
        'answer' => 1,
    ],
    '05' => [
        'text' => 'Tots els _TROU_ porten al monestir de Núria.',
        'answers' => ['camines', 'pistes', 'camins'],
        'answer' => 2,
    ],
    '06' => [
        'text' => 'Els seus _TROU_ arriben demà.',
        'answers' => ['germanes', 'germans', 'germà'],
        'answer' => 1,
    ],
    '07' => [
        'text' => 'Te podràs banyar al llac, però aquí no hi ha pas _TROU_ de sorra.',
        'answers' => ['platges', 'natges', 'ratxes'],
        'answer' => 0,
    ],
    '08' => [
        'text' => 'Me sap greu, no s’admeten els _TROU_ a l’hotel.',
        'answers' => ['vegetals', 'animals', 'minerals'],
        'answer' => 1,
    ],
    '09' => [
        'text' => 'D’una vall a l’altra, els _TROU_ canvien completament.',
        'answers' => ['paisatges', 'homenatges', 'carruatges'],
        'answer' => 0,
    ],
    '10' => [
        'text' => 'Els excursionistes duen _TROU_ ben plenes.',
        'answers' => ['burilles ', 'motxilles', 'manilles'],
        'answer' => 1,
    ],
];

@endphp

@extends('layouts.exercice-qcm-texte-texte', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
