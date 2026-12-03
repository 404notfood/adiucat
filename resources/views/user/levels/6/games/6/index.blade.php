@php

$level = 6;
$index = 6;
$name = 'Prats de Mólló';

$exercices = [
    '01' => [
        'audio' => 'METEO 01.wav',
        'questions' => ['Demà farà més calor ', 'a la costa', 'a Cerdanya', 'al Vallespir'],
        'answer' => 1,
    ],
    '02' => [
        'audio' => 'METEO 01.wav',
        'questions' => ['S’esperen pluges', 'a la costa', 'a la Cerdanya', 'al Vallespir'],
        'answer' => 3,
    ],
    '03' => [
        'audio' => 'METEO 01.wav',
        'questions' => ['Tindrem la sensació que fa molta calor', 'perquè bufarà vent del sud', 'perquè no farà vent', 'perquè bufarà vent de mar'],
        'answer' => 2,
    ],

    '04' => [
        'audio' => 'METEO 02.wav',
        'questions' => ['Demà matí, plourà primer', 'a les muntanyes', 'a la plana', 'al litoral'],
        'answer' => 1,
    ],
    '05' => [
        'audio' => 'METEO 02.wav',
        'questions' => ['Les temperatures seran', 'de temporada', 'més baixes que de costum', 'més baixes sobretot la tarda'],
        'answer' => 2,
    ],
    '06' => [
        'audio' => 'METEO 02.wav',
        'questions' => ['Demà passat veurem el sol perquè', 'bufarà vent de nord-oest, fins a 70 km/h', 'bufarà vent de mar, fins a 60 km/h', 'ja no tindran més aigua els núvols'],
        'answer' => 1,
    ],

    '07' => [
        'audio' => 'METEO 03.wav',
        'questions' => ['Quina temperatura s’ha pogut registrar al Capcir, la nit passada?', '5 graus a Matamala', '1 grau a Matamala', '3 graus sota zero a Matamala'],
        'answer' => 3,
    ],
    '08' => [
        'audio' => 'METEO 03.wav',
        'questions' => ['Al Puigmal, han mesurat', '50 cm de neu', '70 cm de neu', '1 m de neu'],
        'answer' => 1,
    ],
    '09' => [
        'audio' => 'METEO 03.wav',
        'questions' => ['A la plana, el cel serà', 'ennuvolat', 'clar i assolellat', 'clar amb alguns núvols escassos'],
        'answer' => 1,
    ],

    '10' => [
        'audio' => 'METEO 04.wav',
        'questions' => ['Quin temps farà?', 'assolellat el matí i pluges la tarda, amb temperatures dolces', 'estable, cobert tot el dia.', 'assolellat i cobert, alternativament, de manera irregular'],
        'answer' => 3,
    ],
    '11' => [
        'audio' => 'METEO 04.wav',
        'questions' => ['Les temperatures més baixes s’esperen ', 'al Capcir', 'a la Cerdanya', 'al Vallespir'],
        'answer' => 1,
    ],
    '12' => [
        'audio' => 'METEO 04.wav',
        'questions' => ['Què pertorbarà l’estabilitat del temps?', 'una depressió, vinguda de l’oest, que durà aire fred i possibles precipitacions', 'una depressió, vinguda de l’est, que portarà aire fred i vent fort', 'unes pluges vingudes del nord, amb rauxes de vent fins als 80 km/h'],
        'answer' => 1,
    ],
];

@endphp

@extends('layouts.exercice-qcm-son-texte-question', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
