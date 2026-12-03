@extends('layouts.game',array('level' => $level, 'step' => $step))

@section('content')

    <style>
        .exercice-arrow-container {
            display: flex;
            align-items: flex-start !important;
            justify-content: flex-start;
            padding-top: 100px !important;
        }

        /*************************************           TABLET ONLY         ****************************************/
        @media only screen and (min-width: 577px) and (max-width: 768px) {
            #btn-prev, #btn-next, #btn-finish{
                top : calc(50% - 150px);
            }
        }

    </style>

    <audio style="display:none;" id="audio">
        <source id="wav_src" type="audio/wav"/>
    </audio>

    <div class="container-fluid">
        @desktop
        <h2 style="color:#74c6cf; padding-left: 24px; margin: 32px 0 32px;">{{ $name }}</h2>
        @elsedesktop
        <h3 style="color:#74c6cf; margin: 32px 0 32px; text-align: center;">{{ $name }}</h3>
        @enddesktop
        <div class="row justify-content-center">
            @desktop
            <div class="exercice-arrow-container">
                            <span id="btn-prev" class="btn btn-carousel diaporama-arrow" type="button" href="#carousel"
                                  data-slide="prev" style="display:none;">
                                <i class="fas fa-chevron-circle-left"></i>
                            </span>
            </div>
            @enddesktop
            <div class="exercice-container">
                @handheld
                <span id="btn-prev" class="btn btn-carousel diaporama-arrow" type="button" href="#carousel"
                      data-slide="prev" style="display:none;">
                                <i class="fas fa-chevron-circle-left"></i>
                            </span>
                @endhandheld
                <div id="carousel" class="carousel slide" data-interval="false">
                    <div class="carousel-inner" style="max-width: 800px;">
                        <div id="status" class="exercice-status">1 / {{ count($exercices) }}</div>
                        <br/>
                        @foreach ($exercices as $key => $exercice)
                            <div class="carousel-item <?php if ($key == '1') {
                                echo 'active';
                            } ?>">
                                @desktop
                                <div class="audio-rectangle" onclick="playAudio('equalizer_{{ $key }}')">
                                    <img src="{{ asset('images/img/play.svg') }}" class="play-icon">
                                    @include('components.music-bars',['equalizerId' => "equalizer_$key"])
                                </div>
                                @enddesktop

                                @handheld
                                <div class="audio-rectangle flex-column justify-content-center align-items-center" onclick="playAudio('equalizer_{{ $key }}')">
                                    <div style="height: 120px; width: calc(100% - 50px)">
                                        @include('components.music-bars',['equalizerId' => "equalizer_$key"])
                                    </div>
                                    <img src="{{ asset('images/img/play.svg') }}" class="play-icon">
                                </div>
                                @endhandheld

                                <div class="pt-3">
                                    <div class="exercice-answers-container">
                                        @foreach ($exercice['images'] as $k => $image)
                                            <img class="answer-image answer-element"
                                                 style="width: calc( {{ 100 / count($exercice['images']) }}% - 16px);"
                                                 src="{{ asset('storage/l' . $level . '/g' . $index . '/' . $image) }}"
                                                 alt="slide"
                                                {{ "data-answer='" . $exercice['images'][$exercice['answer']] . "'" }}
                                                {{ $k === $exercice['answer'] ? 'data-correct=true' : 'data-correct=false' }}
                                            />
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @handheld
                <span id="btn-next" class="btn btn-carousel diaporama-arrow" type="button" href="#carousel"
                      data-slide="next">
                                <i class="fas fa-chevron-circle-right"></i>
                            </span>
                <button id="btn-finish" class="btn btn-success float-right" type="button"
                        style="display:none;">Terminer
                </button>
                @endhandheld
            </div>
            @desktop
            <div class="exercice-arrow-container">
                            <span id="btn-next" class="btn btn-carousel diaporama-arrow" type="button" href="#carousel"
                                  data-slide="next">
                                <i class="fas fa-chevron-circle-right"></i>
                            </span>
                <button id="btn-finish" class="btn btn-success float-right" type="button"
                        style="display:none;">Terminer
                </button>
            </div>
            @enddesktop
            <audio style="display:none;" id="audio">
                <source id="wav_src" type="audio/wav"/>
            </audio>
        </div>
    </div>


    <script>

        $(document).ready(function () {
            $('#carousel').on('slide.bs.carousel', function () {
                $('#audio')[0].pause();
            })
        });

        @php
            echo("var audios = [];");

            foreach ($exercices as $key => $exercice){
                $audio = asset('storage/l' . $level . '/g' . $index . '/' . $exercice['audio']);
                echo('audios.push("'.$audio.'");');
            }
        @endphp

        $(window).on('load', function () {
            $("#wav_src").attr("src", audios[0]);
        });

    </script>

    <script>
        function playAudio(equalizerId) {
            $('#audio')[0].pause();
            $('#audio')[0].load();
            $('#audio')[0].play();
            $('#audio')[0].addEventListener("play", function (media) {
                activateEqualizer(equalizerId);
            })
            $('#audio')[0].addEventListener("pause", function (media) {
                stopEqualizer(equalizerId);
            })
        }
    </script>

@endsection
