@extends('layouts.game',array('level' => $level, 'step' => $step))

@section('content')
<style>
    .exercice-arrow-container{
        display: flex;
        align-items: flex-start !important;
        justify-content: flex-start;
        padding-top: 30px !important;
    }

    @media only screen and (max-width: 768px) {
        #btn-prev, #btn-next, #btn-finish {
            top: calc(50% - 150px);
            padding: 0 !important;
        }

        #btn-prev{
            left: 4px;
        }

        #btn-next, #btn-finish{
            right: 4px;
        }

        .exercice-answers-container{
            padding: 0 32px;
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
                        <span id="btn-prev" class="btn btn-carousel diaporama-arrow" type="button" href="#carousel" data-slide="prev" style="display:none;">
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
                            <div class="carousel-inner text-center">
                                <div id="status" class="exercice-status">1 / {{ count($exercices) }}</div>
                                <br />
                                @foreach ($exercices as $key => $exercice)
                                <div class="carousel-item <?php if ($key == '1') {echo 'active';} ?>">
                                    <div class="trou-container font-italic text-left"> {!! $exercice['text'] !!} </div>
                                    <div class="trou-container" style="font-weight: 500;"> {!! $exercice['question'] !!} </div>
                                    <div class="exercice-answers-container" style="width: 600px;">
                                            @foreach ($exercice['answers'] as $k => $question)
                                            <button type="button" class="btn btn-outline-primary answer-button answer-element"
                                                {{ "data-answer='" . $exercice['answers'][$exercice['answer']] . "'" }}
                                                {{ $k === $exercice['answer'] ? 'data-correct=true' : 'data-correct=false' }}>
                                                {{ $question }}
                                            </button>
                                            @endforeach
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
                        <span id="btn-next" class="btn btn-carousel diaporama-arrow" type="button" href="#carousel" data-slide="next">
                            <i class="fas fa-chevron-circle-right"></i>
                        </span>
                        <button id="btn-finish" class="btn btn-success" type="button" style="display:none; margin-top:20px;">Terminer
                        </button>
                    </div>
                    @enddesktop

    </div>
</div>

@endsection
