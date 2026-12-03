@php

$level = 7;
$index = 2;
$name = 'Mercat de Sant Antoni';

$exercices = [
    '01' => [
        'text' => 'Bon dia reina! Com la vols la poma? Més aviat _TROU_?',
        'answers' => ['roig ', 'verda', 'madur'],
        'answer' => 1,
    ],
    '02' => [
        'text' => 'I també voldria mig quilo de _TROU_.',
        'answers' => ['tomàquet', 'vi blanc', 'aigua mineral'],
        'answer' => 0,
    ],
    '03' => [
        'text' => 'En aquest bar fan uns  _TROU_ boníssims. Hi esmorzo cada dia d’un de pa amb pernil.',
        'answers' => ['peixos ', 'acudits', 'entrepans'],
        'answer' => 2,
    ],
    '04' => [
        'text' => 'I  a quant va el _TROU_ ? I la sardina?',
        'answers' => ['formatge', 'pebrot', 'lluç'],
        'answer' => 2,
    ],
    '05' => [
        'text' => 'Posi’m un tall de formatge, sisplau, ben _TROU_.',
        'answers' => ['gruixut', 'madur', 'roig'],
        'answer' => 0,
    ],
    '06' => [
        'text' => 'Faré una sopa, aquest vespre. Ja tinc les trumfes i els naps. Em caldria un parell de  _TROU_.',
        'answers' => ['porrons', 'puros', 'porros'],
        'answer' => 2,
    ],
    '07' => [
        'text' => 'Jo, el _TROU_ el faig fregit amb sucre. De cops, al forn, sencer. I també a talls, al forn, barrejat amb patates i pastanagues.',
        'answers' => ['pastís', 'moniato', 'julivert'],
        'answer' => 1,
    ],
    '08' => [
        'text' => 'És tradició que al mercat el botiguer regali un ram de _TROU_ . A les grans superfícies, ca!, te’l fan pagar.',
        'answers' => ['julivert', 'farigola', 'romaní'],
        'answer' => 0,
    ],
    '09' => [
        'text' => 'És un productor de l’Empordà, que cria els _TROU_ a la muntanya. Les costelles són excel·lents tant amb tomàquet com a la planxa.',
        'answers' => ['ànecs', 'galls dindi', 'xais'],
        'answer' => 2,
    ],
    '10' => [
        'text' => 'Posi’m dos _TROU_ verds, i dos vermells, també. I una ceba.',
        'answers' => ['préssecs', 'pebrots', 'alvocats'],
        'answer' => 1,
    ],
    '11' => [
        'text' => 'No estic gens contenta! Els dos _TROU_ que me vau vendre ahir eren ben marrons, massa madurs.',
        'answers' => ['advocats', 'castanyes', 'alvocats'],
        'answer' => 2,
    ],
    '12' => [
        'text' => 'Me sap greu, ja no tinc més _TROU_, no me’n queda gens.',
        'answers' => ['taronja', 'préssec', 'farina'],
        'answer' => 2,
    ],
    '13' => [
        'text' => 'Me sap greu, ja no tinc més _TROU_, no me’n queda cap.',
        'answers' => ['farina', 'sucre', 'taronja'],
        'answer' => 2,
    ],
    '14' => [
        'text' => 'Que sembla bona aqueixa _TROU_. En prendré dues rajoles.',
        'answers' => ['pruna', 'xocolata', 'aigua gasosa'],
        'answer' => 1,
    ],
    '15' => [
        'text' => 'I no et descuidis de comprar les _TROU_ de vi.',
        'answers' => ['ampolles', 'llaunes', 'gerros'],
        'answer' => 0,
    ],
    '16' => [
        'text' => 'I si el mercat és tancat, trobaràs una botiga de _TROU_ a la cantonada. Hi venen de tot, fruites, verdures, begudes, bescuits, tot el que necessites.',
        'answers' => ['queviures', 'vetes i fils', 'mai tanquis'],
        'answer' => 0,
    ],
];

@endphp

@extends('layouts.exercice-qcm-texte-texte', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
