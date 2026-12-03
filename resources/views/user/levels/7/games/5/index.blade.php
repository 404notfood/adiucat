@php

$level = 7;
$index = 5;
$name = 'La Sagrada Família';

$exercices = [
    '01' => [
        'audio' => '01 AJUNTAMENT.wav',
        'questions' => ['Just davant l’edifici de la Generalitat, plaça Sant Jaume, hi ha el govern municipal.', 'Davant la Seu, cada diumenge, s’hi ballen sardanes.', 'Ara surten els actors, hi vaig que vull saludar-los.'],
        'answer' => 0,
    ],
    '02' => [
        'audio' => '02 OFICINA TURISME.wav',
        'questions' => ['Entrem-hi, que posarem un ciri a la Mare de Déu dels Desemparats.', 'Entrem-hi, que comprarem un paraigua.', 'Entrem-hi, que necessitem plànols de la ciutat. '],
        'answer' => 2,
    ],
    '03' => [
        'audio' => '03 ELS CORREUS.wav',
        'questions' => ['Hi vull posar un bonic segell, en Pasqual els coŀlecciona.', 'A punt per passar la línia d’arribada!', 'No corris, prendrem el següent.'],
        'answer' => 0,
    ],
    '04' => [
        'audio' => '04 HOSPITAL.wav',
        'questions' => ['Digues el primer que et passi pel cap, encara que sembli boig.', 'Primer heu de passar pel CAP, i si és greu, una ambulància vos hi portarà.', 'No dubto ni un instant de l’hospitalitat dels catalans.'],
        'answer' => 1,
    ],
    '05' => [
        'audio' => '05 EL BAR.wav',
        'questions' => ['Un llobarro de mig quilo, sisplau', 'Un tallat i un entrepà, sisplau', 'Teniu mitjons amb ratlles?'],
        'answer' => 1,
    ],
    '06' => [
        'audio' => '06 EL RESTAURANT.wav',
        'questions' => ['El compte sisplau', 'A quant van els musclos?', 'Tinc un queixal que me fa mal.'],
        'answer' => 0,
    ],
    '07' => [
        'audio' => '07 EL CINEMA.wav',
        'questions' => ['És subtitulada en català.', 'Silenci, que s’obre el teló!', 'Fan una gira per tota Europa.'],
        'answer' => 0,
    ],
    '08' => [
        'audio' => '08 LA COMISSARIA.wav',
        'questions' => ['Obrim el cava. Per molts anys!', 'Li han robat la cartera amb la targeta i el DNI. Poc diner.', 'I no descuidis pas les taronges aquesta vegada.'],
        'answer' => 1,
    ],
    '09' => [
        'audio' => '09 LA FARMACIA.wav',
        'questions' => ['Dijous, paella!', 'Endavant les atxes!', 'Em fa mal la panxa!'],
        'answer' => 2,
    ],
    '10' => [
        'audio' => '10 EL MUSEU.wav',
        'questions' => ['No se pot visitar durant la missa.', 'Se pot veure el taller de Gaudí només les tardes.', 'Les visites, a partir de les 14h, el matí només són per les cures.'],
        'answer' => 1,
    ],
    '11' => [
        'audio' => '11 EL TEATRE.wav',
        'questions' => ['Silenci, que s’obre el teló.', 'Comença just després dels anuncis.', 'Quin queixal us fa mal?'],
        'answer' => 0,
    ],
    '12' => [
        'audio' => '12 LA BIBLIOTECA.wav',
        'questions' => ['El Costumari Català, a la segona planta.', 'El Corte Inglés, a la tercera cantonada.', 'Can Felip, al fons a mà dreta'],
        'answer' => 0,
    ],
    '13' => [
        'audio' => '13 EL BANC.wav',
        'questions' => ['No, aquesta cadira és ocupada.', 'Mans enlaire, i piquem fort.', 'Voldria fer un gir, sisplau.'],
        'answer' => 2,
    ],
    '14' => [
        'audio' => '14 HOTEL.wav',
        'questions' => ['No hi ha manera de tenir aigua calenta.', 'És la clau de l’èxit.', 'Em sap greu, ja no queda cap seient lliure.'],
        'answer' => 0,
    ],
];

@endphp

@extends('layouts.exercice-qcm-son-texte', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
