@php

$level = 2;
$index = 4;

$name = 'ALIMENTS';

$exercices = [
    '1' => [
        'image' => 'ARROS BLANC.jpg',
        'texts' => [0 => 'M’AGRADA L’ARRÒS BLANC'],
        'sounds' => [0 => 'ARROS BLANC.wav'],
    ],
    '2' => [
        'image' => 'BULLIR PASTA.jpg',
        'texts' => [0 => 'FAIG BULLIR LA PASTA'],
        'sounds' => [0 => 'BULLIR PASTA.wav'],
    ],
    '3' => [
        'image' => 'MANTEGA NEVERA.jpg',
        'texts' => [0 => 'LA MANTEGA ÉS A LA NEVERA'],
        'sounds' => [0 => 'MANTEGA NEVERA.wav'],
    ],
    '4' => [
        'image' => 'LLET CALENTA.jpg',
        'texts' => [0 => 'NO M’AGRADA LA LLET CALENTA'],
        'sounds' => [0 => 'LLET CALENTA.wav'],
    ],
    '5' => [
        'image' => 'FARINA BLANCA.jpg',
        'texts' => [0 => 'LA FARINA ÉS BLANCA'],
        'sounds' => [0 => 'FARINA BLANCA.wav'],
    ],
    '6' => [
        'image' => 'MENJAR PEIX.jpg',
        'texts' => [0 => 'TINC GANES DE MENJAR PEIX'],
        'sounds' => [0 => 'MENJAR PEIX.wav'],
    ],
    '7' => [
        'image' => 'MENJAR CARN.jpg',
        'texts' => [0 => 'NO MENGI PAS CARN'],
        'sounds' => [0 => 'MENJAR CARN.wav'],
    ],
    '8' => [
        'image' => 'ENCANTA MARISC.jpg',
        'texts' => [0 => 'M’ENCANTA EL MARISC '],
        'sounds' => [0 => 'ENCANTA MARISC.wav'],
    ],
    '9' => [
        'image' => 'PA FORMATGE.jpg',
        'texts' => [0 => 'PER ESPERTINAR VULL PA I FORMATGE'],
        'sounds' => [0 => 'PA FORMATGE.wav'],
    ],
    '10' => [
        'image' => 'MENJAR IOGURT.jpg',
        'texts' => [0 => 'MENGI UN IOGURT CADA MATÍ'],
        'sounds' => [0 => 'MENJAR IOGURT.wav'],
    ],
];

@endphp

@extends('layouts.diaporama-audio',array('exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name))
