@php

$level = 6;
$index = 11;
$name = 'Vic';

$exercices = [
    '01' => [
        'text' => 'Tothom sap que Andorra és _TROU_ :  el president de la república francesa i el bisbe de la Seu d’Urgell hi tenen  poder, són coprínceps.',
        'answers' => ['un coprincipat ', 'una república', 'una monarquia'],
        'answer' => 0,
    ],
    '02' => [
        'text' => 'Saps que Andorra és representada a l’ONU. D’ençà que la constitució andorrana va ser aprovada l’any _TROU_ , la bandera andorrana oneja a la seu de l’ONU.',
        'answers' => ['1950', '1945', '1993'],
        'answer' => 2,
    ],
    '03' => [
        'text' => 'El discurs d’entrada a l’ONU el va fer _TROU_. És el primer discurs en català que es va fer a l’ONU.',
        'answers' => ['L’Òscar RIBAS', 'La reina Elizabeth', 'Valéry GISCARD D’ESTAING'],
        'answer' => 0,
    ],
    '04' => [
        'text' => 'Aquí no hi ha departaments ni comarques, ni municipis. El país compta set _TROU_ que són Canillo, Encamp, Les Escaldes-Engordanys, Andorra La Vella, Sant Julià de Lòria, La Massana, Ordino .',
        'answers' => ['ciutats', 'parròquies', 'termes'],
        'answer' => 1,
    ],
    '05' => [
        'text' => 'Jo m’he perdut! Ara me diuen que la capital d’Andorra  és _TROU_ . Que no és París?',
        'answers' => ['Ordino', 'Encamp', 'Andorra La Vella'],
        'answer' => 2,
    ],
    '06' => [
        'text' => 'La guia ens ha explicat que el nou parlament andorrà es troba a costat de _TROU_ . Era una casa que va ser comprada al segle divuit quan hi havia el consell de la terra. Avui, només els actes importants s’hi fan.',
        'answers' => ['la Casa de la Vall', 'la Casa Batlló', 'l’església de Sant Joan de Caselles de Canillo'],
        'answer' => 0,
    ],
    '07' => [
        'text' => 'Nos farem un tip d’art _TROU_ . Comencem per Sant Joan de Caselles, a l’entrada nord de Canillo? ',
        'answers' => ['gòtic', 'andòrric', 'romànic'],
        'answer' => 2,
    ],
    '08' => [
        'text' => 'El riu que passa per Andorra és el Riu _TROU_ . També hi ha el riu Madriu.',
        'answers' => ['Valira', 'Tet', 'Tec'],
        'answer' => 0,
    ],
    '09' => [
        'text' => 'La Santa patrona és la Mare de Déu de _TROU_. Es celebra cada 8 de setembre.',
        'answers' => ['Montserrat', 'Lourdes', 'Meritxell'],
        'answer' => 2,
    ],
    '10' => [
        'text' => 'L’antic santuari de Meritxell es va cremar. L’any _TROU_ en van construir un nou.',
        'answers' => ['973', '1973', '2003'],
        'answer' => 1,
    ],
    '11' => [
        'text' => 'Demà anirem fins al llac _TROU_, tan famós, que té una central hidràulica, a Les Escaldes-Engordanys. ',
        'answers' => ['de Vilanova de la Raò', 'd’Engollasters', 'de les Bulloses '],
        'answer' => 1,
    ],
    '12' => [
        'text' => 'Ara, me cal descansar. Prou muntanya. Passaré la tarda dins l’aigua calenta. Aniré al termolúdic _TROU_.',
        'answers' => ['Aquabrava', 'Aiguatèbia', 'Caldea'],
        'answer' => 2,
    ],
];

@endphp

@extends('layouts.exercice-qcm-texte-texte', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
