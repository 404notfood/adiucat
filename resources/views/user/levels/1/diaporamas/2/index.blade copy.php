@php
$level = 1;
$index = 1;
$name = "24H DEL DIA";

$exercices = [
    '1' => [
        'image' => '.jpg',
        'texts' => [0 => ''],
        'sounds' => [0 => '.wav'],
    ],
    '2' => [
        'image' => '.jpg',
        'texts' => [0 => ''],
        'sounds' => [0 => '.wav'],
    ],
    '3' => [
        'image' => '.jpg',
        'texts' => [0 => ''],
        'sounds' => [0 => '.wav'],
    ],
    '4' => [
        'image' => '.jpg',
        'texts' => [0 => ''],
        'sounds' => [0 => '.wav'],
    ],
    '5' => [
        'image' => '.jpg',
        'texts' => [0 => ''],
        'sounds' => [0 => '.wav'],
    ],
    '6' => [
        'image' => '.jpg',
        'texts' => [0 => ''],
        'sounds' => [0 => '.wav'],
    ],
    '7' => [
        'image' => '.jpg',
        'texts' => [0 => ''],
        'sounds' => [0 => '.wav'],
    ],
    '8' => [
        'image' => '.jpg',
        'texts' => [0 => ''],
        'sounds' => [0 => '.wav'],
    ],
    '9' => [
        'image' => '.jpg',
        'texts' => [0 => ''],
        'sounds' => [0 => '.wav'],
    ],
    '10' => [
        'image' => '.jpg',
        'texts' => [0 => ''],
        'sounds' => [0 => '.wav'],
    ],
    '11' => [
        'image' => '.jpg',
        'texts' => [0 => ''],
        'sounds' => [0 => '.wav'],
    ],
    '12' => [
        'image' => '.jpg',
        'texts' => [0 => ''],
        'sounds' => [0 => '.wav'],
    ]
];
@endphp

@extends('layouts.diaporama-audio',array('exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name))
