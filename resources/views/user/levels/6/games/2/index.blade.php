@php

$level = 6;
$index = 2;
$name = 'ANDORRA LA VELLA';

$exercices = [
    '01' => [
        'text' => 'El consultes si tens massa febre.',
        'audios' => ['EL METGE.wav', 'EL PERRUQUER.wav'],
        'answer' => 0,
    ],
    '02' => [
        'text' => 'T’ha après a llegir i escriure.',
        'audios' => ['LA VENEDORA.wav', 'LA MESTRA.wav'],
        'answer' => 1,
    ],
    '03' => [
        'text' => 'Si vols canviar de pentinat, o tallar-te els cabells més curts, hi has de prendre cita.',
        'audios' => ['EL PERRUQUER.wav', 'LA PROFESSORA.wav'],
        'answer' => 0,
    ],
    '04' => [
        'text' => 'Quin dinar més bo! Feliciteu-lo de part nostra.',
        'audios' => ['EL CUINER.wav', 'EL FORNER.wav'],
        'answer' => 0,
    ],
    '05' => [
        'text' => 'Concep cases i edificis.',
        'audios' => ['EMPRESARIA.wav', 'ARQUITECTE.wav'],
        'answer' => 1,
    ],
    '06' => [
        'text' => 'Te farà unes barres de pa ben cuites.',
        'audios' => ['LA VENEDORA.wav', 'LA FORNERA.wav'],
        'answer' => 1,
    ],
    '07' => [
        'text' => 'Posseeix totes les botigues d’aquest carrer.',
        'audios' => ['EMPRESARIA.wav', 'LA VENEDORA.wav'],
        'answer' => 0,
    ],
    '08' => [
        'text' => 'Quina paciència per aguantar tants mainatges!',
        'audios' => ['EL MESTRE.wav', 'EL METGE.wav'],
        'answer' => 0,
    ],
    '09' => [
        'text' => 'Ben curt a les vores, i amb una clenxa.',
        'audios' => ['EL PERRUQUER.wav', 'EL FORNER.wav'],
        'answer' => 0,
    ],
    '10' => [
        'text' => 'Com els feu els cargols a la llauna?',
        'audios' => ['LA METGESSA.wav', 'LA CUINERA.wav'],
        'answer' => 1,
    ],
    '11' => [
        'text' => 'Es veu que s’inspira de l’art romànic, tot i que l’edifici és molt modern.',
        'audios' => ['ARQUITECTA.wav', 'EL MESTRE.wav'],
        'answer' => 0,
    ],
    '12' => [
        'text' => 'Penseu invertir o ampliar la plantilla, l’any que ve?',
        'audios' => ['EMPRESARIA.wav', 'ARQUITECTA.wav'],
        'answer' => 0,
    ],
];

@endphp

@extends("layouts.exercice-qcm-texte-son",array("exercices" => $exercices, "level" => $level, "index" => $index, "name"
=> $name, 'step' => $index))
