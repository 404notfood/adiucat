@php

$max_of_levels = config('max_of_levels');
@endphp

@extends('layouts.level', ['level' => $level])

@section('content')
    <div class="container-fluid">
        <h2 style="color:#74c6cf; font-weight:bold;">Mapes</h2>
        <div class="row">
            @for ($i = 1; $i <= $level; $i++)
                <div class="col-md-4 map-container">
                    <a href="/mapa/{{ $i }}" style="background: transparent;">
                        <img src='{{ asset("storage/l$i/maps/" . ($i == $level ? $step : ($i < $level ? $max_of_levels[$i] : 1)) . '.svg') }}'
                            class="map" />
                    </a>
                    <div class="map-label">{{ $i }} - {{ $mapes[$i - 1] }}</div>
                </div>
            @endfor

            @for ($i = $level + 1; $i <= 7; $i++)
                <div class="col-md-4 map-container">
                    <img style="-webkit-filter: grayscale(100%); filter: grayscale(100%);"
                        src='{{ asset("storage/l$i/maps/" . ($i == $level ? $step : ($i < $level ? $max_of_levels[$i] : 1)) . '.svg') }}'
                        class="map" />
                    <div class="map-label">{{ $i }} - {{ $mapes[$i - 1] }}</div>
                </div>
            @endfor

        </div>
    </div>
@endsection
