@extends('layouts.level', array('level' => $level))

@section('content')
    @desktop
    <h2 style="color:#74c6cf; font-weight:bold;">Veure</h2>
    <div class="row">
        @for ($i = 1; $i <= count($videos); $i++)
            <a role="button" href="/v/{{$i}}" class="col-md-4 col-lg-4 btn">
                <img class="video-thumbnail" src="{{ asset('storage/videos/'.$videos[$i-1]['thumbnail']) }}" />
                <div class="map-label">{{ $videos[$i-1]['name'] }}</div>
            </a>
        @endfor
    </div>
    @elsedesktop
    <div style="padding: 16px;">
        <h2 style="color:#74c6cf; font-weight:bold;">Veure</h2>
        <div class="row">
            @for ($i = 1; $i <= count($videos); $i++)
                <a role="button" href="/v/{{$i}}" class="col-md-4 col-lg-4 btn">
                    <img class="video-thumbnail" src="{{ asset('storage/videos/'.$videos[$i-1]['thumbnail']) }}" />
                    <div class="map-label">{{ $videos[$i-1]['name'] }}</div>
                </a>
            @endfor
        </div>
    </div>
    @enddesktop
@endsection
