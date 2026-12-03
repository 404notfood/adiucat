@php

$level = 4;
$index = 2;

$name = "Platja del Miracle";

$exercices = [
    [
        "text" => "Dijous, paella. Calamar, gambes, musclos. Què més?",
        "audios" => ["EL IOGURT.wav", "ARROS.wav"],
        "answer" => 1,
    ],

    [
        "text" => "Vols alguna cosa més, sobre el pa, amb la confitura?",
        "audios" => ["LA MANTEGA.wav", "EL MARISC.wav"],
        "answer" => 0,
    ],

    [
        "text" => "Amb què barrejo el llevat per fer el brioix?",
        "audios" => ["LA LLET.wav", "EL VINAGRE.wav"],
        "answer" => 0,
    ],

    [
        "text" => "Quina bona flaire, quina olor! Què has posat a la teva recepta?",
        "audios" => ["EL FORMATGE.wav", "LES ESPECIES.wav"],
        "answer" => 1,
    ],

    [
        "text" => "I per l’amanida, un raig d’oli d’oliva i un pessic de sal. Què hi falta?",
        "audios" => ["EL VINAGRE.wav", "EL PEIX FRESC.wav"],
        "answer" => 0,
    ],

    [
        "text" => "Tinc la planxa calenta, les herbes a punt, només falta l’essencial.",
        "audios" => ["LA CARN.wav", "ELS OUS.wav"],
        "answer" => 0,
    ],

    [
        "text" => "«Munteu les clares en neu».  No entenc què vol dir. De què parla?",
        "audios" => ["LA PASTA.wav", "ELS OUS.wav"],
        "answer" => 1,
    ],

    [
        "text" => "La dorada, el verat, les sardines, tot d’aquest matí!",
        "audios" => ["EL PEIX FRESC.wav", "ELS OUS.wav"],
        "answer" => 0,
    ],

    [
        "text" => "La gamba de Roses, els llagostins i els escamarlans, directe de la llotja!",
        "audios" => ["EL MARISC.wav", "EL VINAGRE.wav"],
        "answer" => 0,
    ],

    [
        "text" => "Ho passo tot a la planxa: musclos, escopinyes, navalles.",
        "audios" => ["EL MARISC.wav", "ELS OUS.wav"],
        "answer" => 0,
    ],

    [
        "text" => "Us proposo un cabra natural, un cabra fresc amb herbes o un tall d’ovella d’Olot.",
        "audios" => ["EL FORMATGE.wav", "LA CARN.wav"],
        "answer" => 0,
    ],

    [
        "text" => "El fan en una cooperativa local, és un producte quilòmetre zero (km0) , amb llet d’ovella que pasturen aquí mateix.",
        "audios" => ["EL IOGURT.wav", "EL PEBRE.wav"],
        "answer" => 0,
    ],

    [
        "text" => "De segon, tenim conill amb allioli, xai a la brasa o vedella amb gírgoles.",
        "audios" => ["EL PEIX FRESC.wav", "LA CARN.wav"],
        "answer" => 1,
    ],

    [
        "text" => "Jo no vull dorada.  Prendré més aviat la botifarra amb seques.",
        "audios" => ["LA CARN.wav", "EL PEIX FRESC.wav"],
        "answer" => 0,
    ],

];

@endphp

@extends("layouts.exercice-qcm-texte-son",array("exercices" => $exercices, "level" => $level, "index" => $index, "name" => $name, 'step' => $index))
