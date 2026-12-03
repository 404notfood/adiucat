@php
$level = 2;
$sections = ['BAR', 'VESTITS', 'VERBS', 'ALIMENTS'];
@endphp

@extends('layouts.veure', array('level' => $level, "sections" => $sections))
