@extends('layouts.level', array('level' => $level))

@section('content')
    @desktop
    <h2 style="color:#74c6cf; font-weight:bold; margin-top:64px; margin-bottom:16px;">Escoltar</h2>
    <div class="row">
        @for ($i = 1; $i <= count($sections); $i++)
            <div class="col-md-4 col-lg-3">
                <a href="{{$sections[$i-1]['url']}}" class="escolotar">
                    <img src="{{$sections[$i-1]['icon']}}" class="icon" />
                    <div class="name">{{ $sections[$i-1]['name'] }}</div>
                </a>
            </div>
        @endfor
    </div>
    @elsedesktop
    <div style="padding: 16px;">
        <h2 style="color:#74c6cf; font-weight:bold; margin-top: 8px; margin-bottom: 8px;">Escoltar</h2>
        <div class="row">
            @for ($i = 1; $i <= count($sections); $i++)
                <div class="col-md-4 col-lg-3">
                    <a href="{{$sections[$i-1]['url']}}" class="escolotar">
                        <img src="{{$sections[$i-1]['icon']}}" class="icon" />
                        <div class="name">{{ $sections[$i-1]['name'] }}</div>
                    </a>
                </div>
            @endfor
        </div>
    </div>
    @enddesktop
@endsection
