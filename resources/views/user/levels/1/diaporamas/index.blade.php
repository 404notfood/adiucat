@php
$level = 1;
$sections = [
    [
        'name' => 'Transports',
        'icon' => asset("images/icons/transport.png")
    ],
    [
        'name' => '24H DEL DIA',
        'icon' => asset("images/icons/24H.png")
    ],
    [
        'name' => 'METEO',
        'icon' => asset("images/icons/meteo.png")
    ]
];
@endphp

@extends('layouts.escoltar', array('level' => $level, "sections" => $sections))
