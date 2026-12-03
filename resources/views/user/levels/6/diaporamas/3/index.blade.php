@php

$level = 6;
$index = 3;
$name = 'LA FLORA';

$exercices = [
    '1' => [
        'image' => 'MAGRANA1.jpg',
        'texts' => ['LES MAGRANES'],
        'sounds' => ['LES MAGRANES.wav'],
    ],
    '2' => [
        'image' => 'MAGRANER.jpg',
        'texts' => ['EL MAGRANER'],
        'sounds' => ['MAGRANER.wav'],
    ],
    '3' => [
        'image' => 'CASTANYES.jpg',
        'texts' => ['LES CASTANYES'],
        'sounds' => ['LES CASTANYES.wav'],
    ],
    '4' => [
        'image' => 'CASTANYER.jpg',
        'texts' => ['EL CASTANYER'],
        'sounds' => ['CASTANYER.wav'],
    ],
    '5' => [
        'image' => 'AMETLLES.jpg',
        'texts' => ['LES AMETLLES'],
        'sounds' => ['AMETLLES.wav'],
    ],
    '6' => [
        'image' => 'AMETLLER.jpg',
        'texts' => ['L’AMETLLER'],
        'sounds' => ['AMETLLER.wav'],
    ],
    '7' => [
        'image' => 'AVELLANA.jpg',
        'texts' => ['LES AVELLANES'],
        'sounds' => ['LES AVELLANES.wav'],
    ],
    '8' => [
        'image' => 'AVELLANER.jpg',
        'texts' => ['L’AVELLANER'],
        'sounds' => ['AVELLANER.wav'],
    ],
    '9' => [
        'image' => 'PINYONS.jpg',
        'texts' => ['ELS PINYONS'],
        'sounds' => ['PINYONS.wav'],
    ],
    '10' => [
        'image' => 'PI PINYONER.jpg',
        'texts' => ['EL PI PINYONER'],
        'sounds' => ['PI PINYONER.wav'],
    ],
    '11' => [
        'image' => 'UNA NOGA.jpg',
        'texts' => ['UNA NOGA'],
        'sounds' => ['UNA NOGA.wav'],
    ],
    '12' => [
        'image' => 'NOGUER.jpg',
        'texts' => ['UN NOGUER'],
        'sounds' => ['NOGUER.wav'],
    ],
];

@endphp

@extends('layouts.diaporama-audio', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name])
