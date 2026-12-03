@extends('layouts.level', ['level' => $level])

@section('content')

    <style>
        .carousel-inner {
            max-width: 900px;
        }
    </style>

    @desktop
        <div class="container-fluid d-flex flex-column">
            <h2 style="color:#74c6cf; padding-left: 24px; margin: 32px 0;">{{ $name }}</h2>
            <div class="row justify-content-center align-items-center flex-grow-1">
                <div class="col-lg-10 offset-lg-1 offset-sm-0 col-sm-12">
                    <div style="text-align:center;">
                        <div class="row">
                            <div class="exercice-arrow-container">
                                <span id="btn-prev" class="btn btn-carousel diaporama-arrow" type="button" href="#carousel"
                                    data-slide="prev" style="display:none;">
                                    <i class="fas fa-chevron-circle-left"></i>
                                </span>
                            </div>
                            <div class="col-lg-9 col-xl-7">
                                <div id="carousel" class="carousel slide" data-interval="false">
                                    <div class="carousel-inner">
                                        <div id="status" class="exercice-status">1 / {{ count($exercices) }}</div>
                                        <br />
                                        @foreach ($exercices as $key => $exercice)
                                            <div class="carousel-item <?php if ($key == '1') {
                                                echo 'active';
                                            } ?>">
                                                <img class="m-auto" style="width: 100%; border:1px solid #eee;"
                                                    src="{{ asset('storage/l' . $level . '/d' . $index . '/' . $exercice['image']) }}"
                                                    alt="First slide">
                                                <div class="pt-3">
                                                    <div class="exercice-answers-container">
                                                        @foreach ($exercice['texts'] as $k => $text)
                                                            <div>
                                                                <div style="max-width: 100%; white-space: normal;">
                                                                    {{ $text }}
                                                                </div>
                                                                <br /> <br />
                                                                <div class="audio-rectangle-small"
                                                                    style="width: 180px; margin: 0 auto;"
                                                                    onclick="playTextAudio('{{ asset('storage/l' . $level . '/d' . $index . '/' . $exercice['sounds'][$k]) }}', 'equalizer_{{ $key }}{{ $k }}')">
                                                                    <img src="{{ asset('images/img/play.svg') }}"
                                                                        class="play-icon">
                                                                    @include('components.music-bars-small',
                                                                        ['equalizerId' => "equalizer_$key$k"])
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="exercice-arrow-container">
                                <span id="btn-next" class="btn btn-carousel diaporama-arrow" type="button" href="#carousel"
                                    data-slide="next">
                                    <i class="fas fa-chevron-circle-right"></i>
                                </span>
                                <button id="btn-finish" class="btn btn-success float-right" type="button"
                                    style="display:none;">Terminer
                                </button>
                            </div>
                            <audio style="display:none;" id="audio">
                                <source id="wav_src" type="audio/wav" />
                            </audio>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- -------------------------------------  MOBILE AND TABLE  -------------------------------------------------- --}}
    @elsedesktop
        <div class="container-fluid d-flex flex-column">
            <h4 style="color:#74c6cf; padding-left: 24px; margin: 32px 0; text-align: center;">{{ $name }}</h4>
            <div class="row justify-content-center align-items-center flex-grow-1">
                <div style="text-align:center;">
                    <div class="row">
                        <div class="col-12">
                            <span id="btn-prev" class="btn btn-carousel diaporama-arrow" type="button" href="#carousel"
                                data-slide="prev" style="display:none;">
                                <i class="fas fa-chevron-circle-left"></i>
                            </span>
                            <div id="carousel" class="carousel slide" data-interval="false">
                                <div class="carousel-inner">
                                    <div id="status" class="exercice-status">1 / {{ count($exercices) }}</div>
                                    <br />
                                    @foreach ($exercices as $key => $exercice)
                                        <div class="carousel-item <?php if ($key == '1') {
                                            echo 'active';
                                        } ?>">
                                            <img class="m-auto" style="width: 100%; border:1px solid #eee;"
                                                src="{{ asset('storage/l' . $level . '/d' . $index . '/' . $exercice['image']) }}"
                                                alt="First slide">
                                            <div class="pt-3">
                                                <div class="exercice-answers-container">
                                                    @foreach ($exercice['texts'] as $k => $text)
                                                        <div>
                                                            {{ $text }}
                                                            <br /> <br />
                                                            <div class="audio-rectangle-small"
                                                                style="width: 180px; margin: 0 auto;"
                                                                onclick="playTextAudio('{{ asset('storage/l' . $level . '/d' . $index . '/' . $exercice['sounds'][$k]) }}', 'equalizer_{{ $key }}{{ $k }}')">
                                                                <img src="{{ asset('images/img/play.svg') }}"
                                                                    class="play-icon">
                                                                @include('components.music-bars-small', [
                                                                    'equalizerId' => "equalizer_$key$k",
                                                                ])
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <span id="btn-next" class="btn btn-carousel diaporama-arrow" type="button" href="#carousel"
                                data-slide="next">
                                <i class="fas fa-chevron-circle-right"></i>
                            </span>
                            <button id="btn-finish" class="btn btn-success float-right" type="button"
                                style="display:none;">Terminer
                            </button>
                        </div>

                        <audio style="display:none;" id="audio">
                            <source id="wav_src" type="audio/wav" />
                        </audio>
                    </div>
                </div>
            </div>
        </div>
    @enddesktop


    <script>
        $(document).ready(function() {
            $('#carousel').on('slide.bs.carousel', function() {
                $('#audio')[0].pause();
            })
        });

        $(document).ready(function() {

            // For the arrows to be centered according to the image
            $(".exercice-arrow-container").css("padding-bottom", $(".exercice-answers-container").height())

            var i = 1;
            $('.btn-carousel').on('click', function() {

                var id = $(this).attr('id');

                if (id == "btn-prev" && i > 1) i--;
                if (id == "btn-next" && i < @php echo count($exercices); @endphp) i++;

                if (i == 1)
                    $("#btn-prev").hide();
                else
                    $("#btn-prev").show();

                if (i == @php echo count($exercices); @endphp) {
                    $("#btn-next").
                    hide();
                    $("#btn-finish").show();
                } else {
                    $("#btn-next").show();
                    $("#btn-finish").hide();
                }

                $("#status").html(i + " / <?php echo count($exercices); ?> ")
            })

        });
    </script>

    <script>
        function playTextAudio(fileName, equalizerId) {

            $('#audio').unbind();
            stopEqualizer(".equalizer");

            $('#wav_src').attr("src", fileName);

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

    <script>
        $('#btn-finish').on('click', function() {
            @php
                $url = '/e';
                echo 'window.location.replace("' . $url . '")';
            @endphp
        })
    </script>

@endsection
