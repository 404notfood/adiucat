@php

$level = 1;

$towns = ['Perpinyà', 'Prada', 'Ceret', 'Argelers', 'Figueres', 'Girona'];

$title = "Mapes Perpinyà - Girona";

@endphp

@extends('layouts.map', array('level' => $level, 'towns' => $towns, 'title' => $title))
