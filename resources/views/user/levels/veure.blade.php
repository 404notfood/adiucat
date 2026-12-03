@php

$max_of_levels = config('max_of_levels');

if (($level == 1 && $step > $max_of_levels[1]) || ($level == 2 && $step > $max_of_levels[2]) || ($level == 3 && $step > $max_of_levels[3]) || ($level == 4 && $step > $max_of_levels[4]) || ($level == 5 && $step > $max_of_levels[5]) || ($level == 6 && $step > $max_of_levels[6])) {
    $level++;
    $step = 1;
}

$all_videos = config('tutos');
$videos = [];

if ($level > 1 || $step > 2) {
    array_push($videos, $all_videos[1]);
}

if ($level > 2 || ($level == 2 && $step >= 1)) {
    array_push($videos, $all_videos[2]);
}

if ($level > 3 || ($level == 3 && $step >= 5)) {
    array_push($videos, $all_videos[3]);
}

if ($level >= 4) {
    array_push($videos, $all_videos[4]);
}

if ($level > 5 || ($level == 5 && $step >= 4)) {
    array_push($videos, $all_videos[5]);
}

if ($level > 6 || ($level == 6 && $step >= 4)) {
    array_push($videos, $all_videos[6]);
}

if ($level > 6 || ($level == 6 && $step >= 9)) {
    array_push($videos, $all_videos[7]);
}

if ($level > 7 || ($level == 7 && $step >= 4)) {
    array_push($videos, $all_videos[8]);
}

if ($level > 7 || ($level == 7 && $step >= 9)) {
    array_push($videos, $all_videos[9]);
}

@endphp

@extends('layouts.veure', ['level' => $level, 'videos' => $videos])
