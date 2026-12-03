@php

$max_of_levels = config('max_of_levels');

if (($level == 1 && $step > $max_of_levels[1]) || ($level == 2 && $step > $max_of_levels[2]) || ($level == 3 && $step > $max_of_levels[3]) || ($level == 4 && $step > $max_of_levels[4]) || ($level == 5 && $step > $max_of_levels[5]) || ($level == 6 && $step > $max_of_levels[6])) {
    $level++;
    $step = 1;
}

$sections = [];

/**
 * LEVEL 1
 */

if ($level > 1 || $step > 1) {
    array_push($sections, [
        'name' => '24H DEL DIA',
        'icon' => asset('images/icons/24H.png'),
        'url' => '/l/1/d/2',
    ]);
}

if ($level > 1 || $step > 3) {
    array_push(
        $sections,
        [
            'name' => 'TRANSPORTS',
            'icon' => asset('images/icons/transport.png'),
            'url' => '/l/1/d/1',
        ],
        [
            'name' => 'METEO',
            'icon' => asset('images/icons/meteo.png'),
            'url' => '/l/1/d/3',
        ],
    );
}

/**
 * LEVEL 2
 */

if ($level > 2 || ($level == 2 && $step > 1)) {
    array_push(
        $sections,
        [
            'name' => 'BAR',
            'icon' => asset('images/icons/bar_01.png'),
            'url' => '/l/2/d/1',
        ],
        [
            'name' => 'ROBA',
            'icon' => asset('images/icons/commerce.png'),
            'url' => '/l/2/d/2',
        ],
    );
}

if ($level > 2 || ($level == 2 && $step > 4)) {
    array_push(
        $sections,
        [
            'name' => 'VERBS',
            'icon' => asset('images/icons/verbs.png'),
            'url' => '/l/2/d/3',
        ],
        [
            'name' => 'ALIMENTS',
            'icon' => asset('images/icons/aliments_02.png'),
            'url' => '/l/2/d/4',
        ],
    );
}

/**
 * LEVEL 3
 */

if ($level > 3 || ($level == 3 && $step > 1)) {
    array_push($sections, [
        'name' => 'LA CIUTAT',
        'icon' => asset('images/icons/ville_02.png'),
        'url' => '/l/3/d/1',
    ]);
}

if ($level > 3 || ($level == 3 && $step > 3)) {
    array_push($sections, [
        'name' => 'ELS PAISATGES',
        'icon' => asset('images/icons/campagne.png'),
        'url' => '/l/3/d/2',
    ]);
}

if ($level > 3 || ($level == 3 && $step > 4)) {
    array_push($sections, [
        'name' => 'LES MESURES',
        'icon' => asset('images/icons/mesure.png'),
        'url' => '/l/3/d/3',
    ]);
}

if ($level > 3 || ($level == 3 && $step > 6)) {
    array_push($sections, [
        'name' => 'VERBS',
        'icon' => asset('images/icons/verbs.png'),
        'url' => '/l/3/d/4',
    ]);
}

/**
 * LEVEL 4
 */

if ($level > 4 || ($level == 4 && $step > 1)) {
    array_push(
        $sections,
        [
            'name' => 'ELS LLEGUMS',
            'icon' => asset('images/icons/legumes.png'),
            'url' => '/l/4/d/1',
        ],
        [
            'name' => 'INFORMÀTICA',
            'icon' => asset('images/icons/informatique_01.png'),
            'url' => '/l/4/d/2',
        ],
    );
}

if ($level > 4 || ($level == 4 && $step > 5)) {
    array_push(
        $sections,
        [
            'name' => 'ELS OFICIS',
            'icon' => asset('images/icons/metier.png'),
            'url' => '/l/4/d/3',
        ],
        [
            'name' => 'LES FRUITES',
            'icon' => asset('images/icons/fruits.png'),
            'url' => '/l/4/d/4',
        ],
    );
}

/**
 * LEVEL 5
 */

if ($level > 5 || ($level == 5 && $step > 2)) {
    array_push($sections, [
        'name' => 'VERBS',
        'icon' => asset('images/icons/verbs.png'),
        'url' => '/l/5/d/1',
    ]);
}

if ($level > 5 || ($level == 5 && $step > 5)) {
    array_push($sections, [
        'name' => 'EL COS',
        'icon' => asset('images/icons/metier.png'),
        'url' => '/l/5/d/2',
    ]);
}

if ($level > 5 || ($level == 5 && $step > 6)) {
    array_push($sections, [
        'name' => 'ELS ALIMENTS',
        'icon' => asset('images/icons/aliments_01.png'),
        'url' => '/l/5/d/3',
    ]);
}

if ($level > 5 || ($level == 5 && $step > 7)) {
    array_push($sections, [
        'name' => 'LA FREQÜÈNCIA',
        'icon' => asset('images/icons/ville_01.png'),
        'url' => '/l/5/d/4',
    ]);
}

/**
 * LEVEL 6
 */

if ($level > 6 || ($level == 6 && $step > 2)) {
    array_push($sections, [
        'name' => 'LA FAUNA',
        'icon' => asset('images/icons/campagne.png'),
        'url' => '/l/6/d/1',
    ]);
}

if ($level > 6 || ($level == 6 && $step > 5)) {
    array_push($sections, [
        'name' => 'EL COS',
        'icon' => asset('images/icons/metier.png'),
        'url' => '/l/6/d/2',
    ]);
}

if ($level > 6 || ($level == 6 && $step > 6)) {
    array_push($sections, [
        'name' => 'LA FLORA',
        'icon' => asset('images/icons/campagne.png'),
        'url' => '/l/6/d/3',
    ]);
}

if ($level > 6 || ($level == 6 && $step > 7)) {
    array_push($sections, [
        'name' => 'LA QUANTITAT',
        'icon' => asset('images/icons/marche.png'),
        'url' => '/l/6/d/4',
    ]);
}

/**
 * LEVEL 7
 */

if ($level > 7 || ($level == 7 && $step > 2)) {
    array_push($sections, [
        'name' => 'ELS ALIMENTS',
        'icon' => asset('images/icons/aliments_02.png'),
        'url' => '/l/7/d/1',
    ]);
}

if ($level > 7 || ($level == 7 && $step > 5)) {
    array_push($sections, [
        'name' => 'EL BAR',
        'icon' => asset('images/icons/bar_01.png'),
        'url' => '/l/7/d/2',
    ]);
}

if ($level > 7 || ($level == 7 && $step > 6)) {
    array_push($sections, [
        'name' => 'LA CIUTAT',
        'icon' => asset('images/icons/ville_02.png'),
        'url' => '/l/7/d/3',
    ]);
}

if ($level > 7 || ($level == 7 && $step > 7)) {
    array_push($sections, [
        'name' => 'LA CASA',
        'icon' => asset('images/icons/maison.png'),
        'url' => '/l/7/d/4',
    ]);
}
@endphp

@extends('layouts.escoltar', ['level' => $level, 'sections' => $sections])
