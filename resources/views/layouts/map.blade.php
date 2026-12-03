@extends('layouts.level', ['level' => $level])

@section('content')
    <style>
        .map {
            max-height: 80vh;
            width: auto;
        }

    </style>

    <h2 style="color:#74c6cf; font-weight:bold;">{{ $title }}</h2>

    <div class="row">
        <div class="col-md-12">
            <a href="/l/{{ $level }}/g/{{ $step }}">
                <img src='{{ asset("storage/l$level/maps/$step.svg") }}' class="map" />
            </a>
            <div class="map-label">{{ $towns[$step - 1] }}</div>
        </div>
    </div>
@endsection
