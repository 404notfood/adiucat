@php
$level = 2;
$sections = [
    [
        'name' => 'BAR',
        'icon' => asset("images/icons/bar_01.png")
    ],
    [
        'name' => 'VESTITS',
        'icon' => asset("images/icons/commerce.png")
    ],
    [
        'name' => 'VERBS',
        'icon' => asset("images/icons/Verbs.png")
    ],
    [
        'name' => 'ALIMENTS',
        'icon' => asset("images/icons/aliments_02.png")
    ]
];
@endphp

@extends('layouts.escoltar', array('level' => $level, "sections" => $sections))
