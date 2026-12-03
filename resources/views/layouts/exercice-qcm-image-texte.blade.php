@extends('layouts.game', ['level' => $level, 'step' => $step])

@section('content')

    <style>
        .carousel-inner {
            min-width: 600px;
        }

        .carousel-item {
            text-align: center;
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
                    <span id="btn-prev" class="btn btn-carousel diaporama-arrow" type="button" href="#carousel"
                        data-slide="prev" style="display:none;">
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
                                <img class="m-auto" style="max-width: 100%; border:1px solid #eee;"
                                    src="{{ asset('storage/l' . $level . '/g' . $index . '/' . $exercice['image']) }}"
                                    alt="First slide">
                                <div class="pt-3">
                                    <div class="exercice-answers-container">
                                        @foreach ($exercice['questions'] as $k => $question)
                                            <button type="button"
                                                class="btn btn-outline-primary answer-button answer-element"
                                                {{ "data-answer='" . $exercice['questions'][$exercice['answer']] . "'" }}
                                                {{ $k === $exercice['answer'] ? 'data-correct=true' : 'data-correct=false' }}>
                                                {{ $question }}
                                            </button>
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
        </div>
    </div>

@endsection
