@php
$level = 4;
$index = 7;
$name = 'Centre comercial - Parc Central';

$exercices = [
    '01' => [
        'text' => 'Ja tinc les pomes _TROU_ en cal pel pastís?',
        'answers' => ['quantes', 'quants'],
        'answer' => 0,
    ],
    '02' => [
        'text' => 'És que jo no tinc _TROU_ paciència. Només una mica.',
        'answers' => ['cap', 'gaire'],
        'answer' => 1,
    ],
    '03' => [
        'text' => 'Me sap greu, de farina, no me’n queda _TROU_. Se m’ha acabat.',
        'answers' => ['gens', 'prou'],
        'answer' => 0,
    ],
    '04' => [
        'text' => '_TROU_ vi hi poses, a la salsa, un decilitre?',
        'answers' => ['Quant', 'Quin'],
        'answer' => 0,
    ],
    '05' => [
        'text' => 'M’he comprat _TROU_ els llibres de l’Eliane Comelade. Tinc la coŀlecció completa!',
        'answers' => ['gairebé', 'tots'],
        'answer' => 1,
    ],
    '06' => [
        'text' => 'Cinc hores de cocció! Sí que ha de coure _TROU_ !',
        'answers' => ['força', 'gens'],
        'answer' => 0,
    ],
    '07' => [
        'text' => 'Ara s’ha cremat. L’has deixat _TROU_ temps al forn. No el podrem menjar.',
        'answers' => ['massa', 'poc'],
        'answer' => 0,
    ],
    '08' => [
        'text' => 'Mira, l’exterior és cruixent, però l’interior no és cuit. No l’has deixat _TROU_ temps al forn.',
        'answers' => ['prou', 'quant', 'quan'],
        'answer' => 0,
    ],
    '09' => [
        'text' => 'Per sis ous, _TROU_ farina cal?',
        'answers' => ['quant', 'quanta', 'quantes'],
        'answer' => 1,
    ],
    '10' => [
        'text' => 'Mare meva! _TROU_ llaunes de cerveses us heu begut? Ja no en queda cap!',
        'answers' => ['Quant', 'Quanta', 'Quantes'],
        'answer' => 2,
    ],
    '11' => [
        'text' => 'De préssecs, ho sento, no me’n queda _TROU_, ni un.',
        'answers' => ['gens', 'prou', 'cap'],
        'answer' => 2,
    ],
    '12' => [
        'text' => 'Realment, no ets _TROU_ diplòmata! No li calia dir que era massa salat!',
        'answers' => ['gens', 'molta'],
        'answer' => 0,
    ],
    '13' => [
        'text' => 'Mira si n’he trobat de bolets. Gírgoles, ceps i oriols, en tinc en _TROU_.',
        'answers' => ['massa', 'munt', 'orri'],
        'answer' => 2,
    ],
    '14' => [
        'text' => 'Heu guanyat la final! Quina sorpresa! _TROU_ m’hi esperava!',
        'answers' => ['tant ', 'força', 'poc'],
        'answer' => 2,
    ],
    '15' => [
        'text' => 'Jo no m’espero per comprar els tiquets. Hi ha _TROU_ gent. No vull fer cua.',
        'answers' => ['massa', 'tan', 'quanta'],
        'answer' => 0,
    ],
    '16' => [
        'text' => 'No posis més aigua, ja n’hi ha  _TROU_. Si en poses més, aigualiràs la salsa.',
        'answers' => ['prou', 'poca'],
        'answer' => 0,
    ],
    '17' => [
        'text' => 'En aquesta recepta cal _TROU_ farina com sucre, 125 grams de cada.',
        'answers' => ['tanta', 'tan', 'quanta'],
        'answer' => 0,
    ],
    '18' => [
        'text' => 'Tenim la mateixa edat, més o _TROU_, no ?',
        'answers' => ['menys', 'tant', 'tan'],
        'answer' => 0,
    ],
    '19' => [
        'text' => 'Queden ben _TROU_ olives. En caldrà comprar demà al mercat.',
        'answers' => ['poques', 'forces', 'força'],
        'answer' => 0,
    ],
    '20' => [
        'text' => 'Encara, sí, posa _TROU_ sucre, fins a 250 grams.',
        'answers' => ['més', 'menys', 'massa'],
        'answer' => 0,
    ],
];
@endphp

@extends('layouts.exercice-qcm-texte-texte', ['exercices' => $exercices, 'level' => $level, 'index' => $index, 'name' => $name, 'step' => $index])
