@extends('layouts.level',array('level' => $level, 'name' => $name))

@section('content')
    <style>
        .level-div{
            border-radius: 5px;
            border: 1px solid #CCC !important;
            margin: 8px;
            text-align: center;
            padding: 24px 36px;
            font-size: 2rem;
        }

    </style>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div style="text-align: center">
                    <div style="padding-top: 16px; padding-bottom: 8px; font-size: 1.5rem; font-weight: 600; color: #00A9DE;">
                        <span style="vertical-align: middle; line-height:35px;">{{ __('Niveau') }} {{$level}} - {{ __('Exercices') }}</span>
                    </div>
                    <div>
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        <div class="row justify-content-center">
                            @for ($i = 1; $i <= $numberOfExercices; $i++)
                                <a role="button" href="/l/{{$level}}/g/{{ $i }}" class="level-div btn btn-light">{{ $i }}</a>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
