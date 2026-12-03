@php

$level = 5;
$index = 3;
$name = 'Castell templer de Gardeny';

$exercices = [
    '01' => [
        'text' => 'Jo ara, _TROU_ sempre al mercat, directament als productors.',
        'answers' => ['compro', 'comprem'],
        'answer' => 0,
    ],
    '02' => [
        'text' => 'Què fem aquesta tarda? _TROU_ la catedral?',
        'answers' => ['Agafem', 'Visitem'],
        'answer' => 1,
    ],
    '03' => [
        'text' => 'No te l’ _TROU_ abans de pagar? I si te va massa petita?',
        'answers' => ['emproves', 'agafes'],
        'answer' => 0,
    ],
    '04' => [
        'text' => 'Si vosaltres _TROU_ les entrades, jo pago les fotografies.',
        'answers' => ['paguem', 'pagueu'],
        'answer' => 1,
    ],
    '05' => [
        'text' => 'A quina hora _TROU_ la sessió?',
        'answers' => ['arriba', 'comença'],
        'answer' => 1,
    ],
    '06' => [
        'text' => 'És l’hotel que ens _TROU_ el taxi per demà, no et preocupis.',
        'answers' => ['encarrega', 'encarreguem'],
        'answer' => 0,
    ],
    '07' => [
        'text' => 'Per fi s’ _TROU_ les obres!',
        'answers' => ['acaben', 'arriben'],
        'answer' => 0,
    ],
    '08' => [
        'text' => 'Quant _TROU_ aquestes espardenyes?',
        'answers' => ['comencen', 'valen'],
        'answer' => 1,
    ],
    '09' => [
        'text' => 'Jo no _TROU_ l’alemany, me sap greu.',
        'answers' => ['comprenc', 'venc'],
        'answer' => 0,
    ],
    '10' => [
        'text' => 'I ells no _TROU_ el català. Com farem?',
        'answers' => ['senten', 'entenen'],
        'answer' => 1,
    ],
    '11' => [
        'text' => 'Escolteu! _TROU_ aquestes repicades? Són les campanes de la Seu.',
        'answers' => ['Sentiu', 'Mengeu'],
        'answer' => 0,
    ],
    '12' => [
        'text' => 'A veure qui _TROU_ més ràpidament. Preparat?',
        'answers' => ['agafa', 'corre'],
        'answer' => 1,
    ],
    '13' => [
        'text' => 'La botiga no _TROU_ a la tarda.',
        'answers' => ['obre', 'obra'],
        'answer' => 0,
    ],
    '14' => [
        'text' => 'Els nens _TROU_ ara, fan una becaina.',
        'answers' => ['dormen', 'dorm'],
        'answer' => 0,
    ],
    '15' => [
        'text' => 'Ja estic a punt . _TROU_ les maletes preparades.',
        'answers' => ['Tinc', 'Vinc'],
        'answer' => 0,
    ],
    '16' => [
        'text' => 'Què feu? _TROU_ a l’excursió?',
        'answers' => ['Venim', 'Veniu'],
        'answer' => 1,
    ],
    '17' => [
        'text' => 'Aquest camí _TROU_ a un oratori.',
        'answers' => ['condueix', 'redueix'],
        'answer' => 0,
    ],
    '18' => [
        'text' => 'Els nens ja no _TROU_, passen tota l’estona davant els jocs vídeo.',
        'answers' => ['pateixen', 'llegeixen'],
        'answer' => 1,
    ],
    '19' => [
        'text' => 'El teu germà _TROU_ noruec, no?',
        'answers' => ['parla', 'parlem'],
        'answer' => 0,
    ],
];

@endphp

@extends('layouts.exercice-qcm-texte-texte', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
