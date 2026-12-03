@php

$level = 3;
$index = 6;

$name = 'El Sìglo Bar';

$exercices = [
    '1' => [
        'text' => 'Quan prendràs el tren, a València, aniràs a _TROU_ un edifici preciós i una emblemàtica mostra del modernisme valencià.',
        'answers' => ['l’Estació del Nord', 'l’Estació de metro'],
        'answer' => 0,
    ],
    '2' => [
        'text' => 'A la plaça més cèntrica de la ciutat hi trobaràs de què comprar segells per les teues cartes. Davant de l’Ajuntament hi ha _TROU_.',
        'answers' => ['l’edifici de Correus', 'l’Estació de metro'],
        'answer' => 0,
    ],
    '3' => [
        'text' => 'Mira aquí tenim _TROU_. Edifici civil del segle XV que té  bessons de la mateixa època, un a Barcelona, un a Palma i un altre a Perpinyà.',
        'answers' => ['l’amfiteatre', 'la llotja'],
        'answer' => 1,
    ],
    '4' => [
        'text' => 'Demà  travessarem la ciutat d’est a oest, a bicicleta, i seguirem  l’antic llit del _TROU_ un parc de 10 km!',
        'answers' => ['riu Túria', 'Rei Jaume'],
        'answer' => 0,
    ],
    '5' => [
        'text' => 'El centre històric de la ciutat guarda encara dues majestuoses portes de l’antiga muralla: _TROU_ i les torres de Quart.',
        'answers' => ['El Castellàs', 'les torres de Serrans'],
        'answer' => 1,
    ],
    '6' => [
        'text' => 'M’han dit que davant la Catedral, cada mes, es reuneix _TROU_,  format per pagesos per arbitrar problema de regatge. I l’han inscrit al Patrimoni Cultural Immaterial de la Humanitat!',
        'answers' => ['El València Futbol Club', 'El Tribunal de les Aigües'],
        'answer' => 1,
    ],
    '7' => [
        'text' => 'Arribem a la plaça del Parterre, hi veurem l’estàtua del nostre gran rei, _TROU_ que va afegir València als seus territoris (Mallorca, Barcelona, Urgell i Montpeller) després d’unes guerres de conquesta. ',
        'answers' => ['Jaume Ier', 'Guifré el Pelut'],
        'answer' => 0,
    ],
    '8' => [
        'text' => 'La part més moderna de València és _TROU_ que inclou un museu, un hemisfèric, un aquàrium i una òpera. Conjunt dissenyat per l’arquitecte valencià Calatrava, conegut internacionalment.',
        'answers' => ['la Ciutat de les Ciències', 'Da Vinci Center'],
        'answer' => 0,
    ],
    '9' => [
        'text' => 'Haurem de tornar al març, que vull veure _TROU_ Quatre dies de música, focs artificials, petards  i llums de colors!',
        'answers' => ['les falles', 'la festa de l’ós'],
        'answer' => 0,
    ],
    '10' => [
        'text' => 'Aquest restaurador m’assegura que la paella típica valenciana no porta peix ni marisc. Només _TROU_',
        'answers' => ['carn i verdures', 'verdures i cargols'],
        'answer' => 0,
    ],
    '11' => [
        'text' => 'Què et sembla si agafem el metro per anar a Alboraia a beure la millor _TROU_ del món? Que no saps el que és? Es tracta d’una beguda vegetal feta amb un tubèrcul que es diu “xufa”. ',
        'answers' => ['xucruta', 'orxata'],
        'answer' => 1,
    ],
    '12' => [
        'text' => 'Aquí diuen “metxe” en lloc de “metge”, i també he sentit “txitar” per “gitar”. Deu ser això que en diuen el parlar _TROU_',
        'answers' => ['apitxat', 'salat'],
        'answer' => 0,
    ],
];

@endphp

@extends('layouts.exercice-qcm-texte-texte', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
