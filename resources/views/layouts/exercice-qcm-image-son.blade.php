@extends('layouts.game', ['level' => $level, 'step' => $step])

@section('content')

    <style>
        .carousel-inner,
        .exercice-container img {
            max-width: 800px;
        }


        @media only screen and (max-width: 768px) {
            .answer-element {
                border: none;
                padding: 8px 16px 8px !important;
                margin: auto auto 16px !important;
            }

            .exercice-answers-container {
                flex-direction: column;
            }
        }

    </style>

    <div class="container-fluid">
        @desktop
            <h2 style="color:#74c6cf; padding-left: 24px; margin: 32px 0 32px;">{{ $name }}</h2>
        @elsedesktop
            <h3 style="color:#74c6cf; margin: 32px 0 32px; text-align: center;">{{ $name }}</h3>
        @enddesktop
        <div class="row justify-content-center">

            @desktop
                <div class="exercice-arrow-container">
                    <span id="btn-prev" class="btn btn-carousel diaporama-arrow" type="button" href="#carousel" data-slide="prev"
                        style="display:none;">
                        <i class="fas fa-chevron-circle-left"></i>
                    </span>
                </div>
            @enddesktop
            <div class="exercice-container">
                @handheld
                    <span id="btn-prev" class="btn btn-carousel diaporama-arrow" type="button" href="#carousel" data-slide="prev"
                        style="display:none;">
                        <i class="fas fa-chevron-circle-left"></i>
                    </span>
                @endhandheld
                <div id="carousel" class="carousel slide" data-interval="false">
                    <div class="carousel-inner">
                        <div id="status" class="exercice-status">1 / {{ count($exercices) }}</div>
                        <br />
                        @foreach ($exercices as $key => $exercice)
                            <div class="carousel-item <?php if ($key == '1') {
                                echo 'active';
                            } ?>">
                                <img class="m-auto" style="width: 100%; border:1px solid #eee;"
                                    src="{{ asset('storage/l' . $level . '/g' . $index . '/' . $exercice['image']) }}"
                                    alt="First slide">
                                <div class="pt-3">
                                    <div class="exercice-answers-container" style="display: flex; justify-content: center;">
                                        @foreach ($exercice['audios'] as $k => $audio)
                                            <div style="display: flex; align-items: center; width: auto; padding: 1px 2px; margin-right: 32px;"
                                                class="answer-element"
                                                {{ "data-answer='" . $exercice['audios'][$exercice['answer']] . "'" }}
                                                {{ $k === $exercice['answer'] ? 'data-correct=true' : 'data-correct=false' }}>

                                                <div class="audio-rectangle-small"
                                                    onclick="onSoundClick(event,'{{ asset('storage/l' . $level . '/g' . $index . '/' . '' . $audio) }}', 'equalizer_{{ $key }}{{ $k }}')">
                                                    <img src="{{ asset('images/img/play.svg') }}" class="play-icon">
                                                    @include('components.music-bars-small', ['equalizerId' => "equalizer_$key$k"])
                                                </div>

                                                <div class="audio-answer-button"></div>
                                            </div>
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
                    <button id="btn-finish" class="btn btn-success float-right" type="button" style="display:none;">Terminer
                    </button>
                @endhandheld
            </div>
            @desktop
                <div class="exercice-arrow-container">
                    <span id="btn-next" class="btn btn-carousel diaporama-arrow" type="button" href="#carousel"
                        data-slide="next">
                        <i class="fas fa-chevron-circle-right"></i>
                    </span>
                    <button id="btn-finish" class="btn btn-success float-right" type="button" style="display:none;">Terminer
                    </button>
                </div>
            @enddesktop
            <audio style="display:none;" id="audio">
                <source id="audio_src" type="audio/wav" />
            </audio>

        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#carousel').on('slide.bs.carousel', function() {
                $('#audio')[0].pause();
            })
        });

        function onSoundClick(event, audioUrl, equalizerId) {
            event.stopPropagation();
            $('#audio').unbind();
            stopEqualizer(".equalizer");
            playTextAudio(audioUrl, equalizerId);
        }

        function playTextAudio(fileName, equalizerId) {

            $('#audio_src').attr("src", fileName);
            $('#audio')[0].pause();
            $('#audio')[0].load();
            $('#audio')[0].play();

            $('#audio').bind("play", playCallBack)
            $('#audio').bind("pause", stopCallBack)

            function playCallBack(event) {
                activateEqualizer(equalizerId)
            }

            function stopCallBack(event) {
                stopEqualizer("#" + equalizerId);
                $('#audio').unbind();
            }

        }
    </script>

@endsection
