@php
$level = 2;
$index = 2;

$name = "VESTITS";

$exercices = [
    '1' => [
        'image' => 'DAVANTAL NEGRE.jpg',
        'texts' => [0 => 'UN DAVANTAL NEGRE'],
        'sounds' => [0 => 'DAVANTAL NEGRE.wav'],
    ],
    '2' => [
        'image' => 'CAMISA BLANCA.jpg',
        'texts' => [0 => 'UNA CAMISA BLANCA'],
        'sounds' => [0 => 'CAMISA BLANCA.wav'],
    ],
    '3' => [
        'image' => 'JERSEI VERD.jpg',
        'texts' => [0 => 'UN JERSEI VERD'],
        'sounds' => [0 => 'JERSEI VERD.wav'],
    ],
    '4' => [
        'image' => 'GORRA VERMELLA.jpg',
        'texts' => [0 => 'UNA GORRA VERMELLA'],
        'sounds' => [0 => 'GORRA VERMELLA.wav'],
    ],
    '5' => [
        'image' => 'PANTALONS VERMELLS.jpg',
        'texts' => [0 => 'UNS PANTALONS VERMELLS'],
        'sounds' => [0 => 'PANTALONS VERMELLS.wav'],
    ],
    '6' => [
        'image' => 'ANORAC TARONGE.jpg',
        'texts' => [0 => 'UN ANORAC TARONJA'],
        'sounds' => [0 => 'ANORAC TARONGE.wav'],
    ],
    '7' => [
        'image' => 'UNA BUFANDA ROSA.jpg',
        'texts' => [0 => 'UNA BUFANDA ROSA'],
        'sounds' => [0 => 'BUFANDA ROSA.wav'],
    ],
    '8' => [
        'image' => 'JAQUETA NEGRA.jpg',
        'texts' => [0 => 'UNA JAQUETA NEGRA'],
        'sounds' => [0 => 'JAQUETA NEGRA.wav'],
    ],
    '9' => [
        'image' => 'SAMARRETA LILA.jpg',
        'texts' => [0 => 'UNA SAMARRETA LILA'],
        'sounds' => [0 => 'SAMARRETA LILA.wav'],
    ],
    '10' => [
        'image' => 'SABATES GRISES.jpg',
        'texts' => [0 => 'UNES SABATES GRISES'],
        'sounds' => [0 => 'SABATES GRISES.wav'],
    ],
];

@endphp

@extends('layouts.diaporama-audio',array('exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name))
