@extends('layouts.level', array('level' => $level))

@section('content')
    @desktop
    <h2 style="color:#74c6cf; font-weight:bold; margin-top:64px; margin-bottom:16px; font-weight:400;">Resultat</h2>
    <div class="row">
        <div class="col-md-8 col-lg-6 offset-md-2 offset-lg-3">
            <div href="/l/1/d/1" class="resultat">
                <div class="message">{{ $message }}</div>
                <div class="score">Resultat {{ $mark }}/{{ $total }}</div>
                @if ($passed)
                    <a class="button" href="{{ $returnUrl }}">Tornar al mapa</a>
                @else
                    <div class="row">
                        <div class="col-md-6">
                            <a href="{{ $returnUrl }}" style="text-align: center; display:inline-block;">
                                <i class="fas fa-redo" style="color: #333; font-size: 2rem; margin-bottom:8px;"></i>
                                <div style="color:#000; font-weight:500; font-size:1rem;">Tornar a començar</div>
                            </a>
                        </div>
                        <div class="col-md-6" style="text-align: right;">
                            <a class="button" href="/m" style="margin-top: 8px;">Tornar al mapa</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    @elsedesktop
    <div class="row" style="height: calc(100vh - 108px);">
        <div class="col-md-8 col-lg-6 offset-md-2 offset-lg-3">
            <div class="resultat" style="margin-top: 0; height: 100%; text-align: center;">
                <div class="message">{{ $message }}</div>
                <div class="score" style="margin-top: 16px; margin-bottom: 64px;">Resultat {{ $mark }}/{{ $total }}</div>
                @if ($passed)
                    <a class="button" href="{{ $returnUrl }}">Tornar al mapa</a>
                @else
                    <div class="row">
                        <div class="col-md-6">
                            <a href="{{ $returnUrl }}" style="text-align: center; display:inline-block; margin-bottom: 64px;">
                                <i class="fas fa-redo" style="color: #333; font-size: 2rem; margin-bottom:8px;"></i>
                                <div style="color:#000; font-weight:500; font-size:1rem;">Tornar a començar</div>
                            </a>
                        </div>
                        <div class="col-md-6" style="text-align: center;">
                            <a class="button" href="/m" style="margin-top: 8px;">Tornar al mapa</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    @enddesktop
@endsection
