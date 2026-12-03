@php

$level = 6;
$index = 3;
$name = 'Font-Romeu';

$exercices = [
    '01' => [
        'text' => 'Demà tota la família _TROU_ el tren fins a Girona.',
        'answers' => ['prendrem', 'preniu', 'prenim'],
        'answer' => 0,
    ],
    '02' => [
        'text' => 'I tu, quan _TROU_ les finestres, quin paisatge veus?',
        'answers' => ['obrirem', 'obres', 'obrim'],
        'answer' => 1,
    ],
    '03' => [
        'text' => 'Pau, Lluc, macagondena, què feu? Fa mitja hora que us _TROU_. En tinc prou de perdre temps.',
        'answers' => ['esperes', 'esperi', 'espereu'],
        'answer' => 1,
    ],
    '04' => [
        'text' => 'És el millor restaurant de Puigcerdà. Mireu, jo tastaré la carn de perol i de segon me _TROU_ els cargols a la llauna.',
        'answers' => ['menjarem', 'manjaré', 'menjaré'],
        'answer' => 2,
    ],
    '05' => [
        'text' => 'La setmana que ve l’ajuntament _TROU_ l’avinguda del Segre per preparar la Fira del Llibre.',
        'answers' => ['tanca', 'tancaran', 'tancarà'],
        'answer' => 2,
    ],
    '06' => [
        'text' => 'Diumenge que ve Puigcerdà _TROU_ una nova plaça. A partir d’ara es dirà plaça Jordi-Pere Cerdà. ',
        'answers' => ['inaugures', 'inaugurarà', 'inaugureu'],
        'answer' => 1,
    ],
    '07' => [
        'text' => 'On viu el teu amic escultor? _TROU_ la casa al centre vila o als afores? ',
        'answers' => ['Té', 'Tindrà', 'Teniu'],
        'answer' => 0,
    ],
    '08' => [
        'text' => 'La plaça s’anima a poc a poc: el peixater _TROU_ sempre el primer.',
        'answers' => ['obra', 'obrirà', 'obre'],
        'answer' => 2,
    ],
    '09' => [
        'text' => 'Un altre dia que tu i jo anirem a Puigcerdà, caminarem a l’entorn de l’estany i _TROU_ una passejada amb barca.',
        'answers' => ['fem', 'farem', 'fareu'],
        'answer' => 1,
    ],
    '10' => [
        'text' => 'Dijous que vé, _TROU_ amb els companys fins a Bell-Lloc.',
        'answers' => ['pugarem', 'pujarem', 'puges'],
        'answer' => 1,
    ],
    '11' => [
        'text' => 'D’allà dalt es veu tota la Cerdanya i _TROU_ imaginar que hi ha una frontera que separa aquest paisatge, aquesta unitat.',
        'answers' => ['costarà', 'costa', 'costen'],
        'answer' => 1,
    ],
    '12' => [
        'text' => 'Al vespre, soparem amb un amic cantant, segur que _TROU_ la guitarra i ens tocarà alguna cançó.',
        'answers' => ['treurà', 'treure', 'treura'],
        'answer' => 0,
    ],
];

@endphp

@extends('layouts.exercice-qcm-texte-texte', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
