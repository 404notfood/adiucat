@extends('layouts.level',array('level',1))

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card" style="text-align:center; border: none;">
{{--                <div class="card-header">--}}
{{--                    <a role="button" href="/l/1/c" class="float-left btn btn-light"><i class="fas fa-home fa-lg"></i></a>--}}
{{--                    {{ __('Niveau') }} 1 - {{ __('Cours') }} 1--}}
{{--                </div>--}}
                    <div>
                        <audio style="display:none;" id="audio">
                            <source id="wav_src" type="audio/wav" />
                        </audio>
                        <br/>
                        {{-- <h5  class="mb-3">Expression écrite QCM: Reconnaître et / ou découvrir des mots clés</h5> --}}
                        <div id="carousel" class="carousel slide" data-interval="false">
                            <div class="carousel-inner">
                                <div id="status">1 / 6</div>
                                @php
                                    $exercices = array(
                                        "1" => array(
                                            "image" => "1.png",
                                            "texts" => array(0 => "EL DIA",1 => "EL SOL"),
                                            "sounds" => array(0 => "EL_DIA.wav",1 => "EL_SOL.wav")
                                        ),
                                        "2" => array(
                                            "image" => "2.png",
                                            "texts" => array(0 => "EL MATI",1 => "L'ESMORZAR"),
                                            "sounds" => array(0 => "EL_MATI.wav",1 => "ESMORZAR.wav")
                                        ),
                                        "3" => array(
                                            "image" => "3.png",
                                            "texts" => array(0 => "EL MIGDIA",1 => "EL DINAR"),
                                            "sounds" => array(0 => "EL_MIGDIA.wav",1 => "EL_DINAR.wav")
                                        ),
                                        "4" => array(
                                            "image" => "4.png",
                                            "texts" => array(0 => "LA TARDA",1 => "L'ESPERTINAR"),
                                            "sounds" => array(0 => "LA_TARDA.wav",1 => "ESPERTINAR.wav")
                                        ),
                                        "5" => array(
                                            "image" => "5.png",
                                            "texts" => array(0 => "EL VESPRE",1 => "EL SOPAR"),
                                            "sounds" => array(0 => "EL_VESPRE.wav",1 => "EL_SOPAR.wav")
                                        ),
                                        "6" => array(
                                            "image" => "6.png",
                                            "texts" => array(0 => "LA NIT",1 => "LA LLUNA"),
                                            "sounds" => array(0 => "LA_NIT.wav",1 => "LA_LLUNA.wav")
                                        )
                                    );
                                @endphp
                                    @foreach ($exercices as $key => $exercice)
                                    <div class="carousel-item <?php if($key=="1") echo ("active"); ?>">
                                        <img class="m-auto" style="max-width: 500px; max-height:300px; border:1px solid #eee;" src="{{ asset('storage/l1/c1/'.$exercice['image']) }}" alt="First slide">
                                        <div class="pt-3">
                                            <div class="exercice-answers-container">
                                                @foreach ($exercice['texts'] as $k => $text)
                                                    <span class="mr-5">
                                                        {{ $text }}
                                                        <i class="ml-2 fas fa-volume-up" style="cursor: pointer;" onclick="playTextAudio('{{ asset('storage/l1/c1/'.$exercice['sounds'][$k]) }}')"></i>
                                                    </span>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                            </div>
                        </div>
                        <br/>
                        <div class="pb-5 pr-3 pl-3">
                            <span id="btn-prev" class="float-left btn btn-carousel" type="button"
                                  href="#carousel" data-slide="prev" style="display:none;">
                                <i class="fas fa-angle-double-left fa-5x" style="color: #00A9DE;"></i>
                            </span>
                            <span id="btn-next" class="float-right btn btn-carousel"
                                  type="button" href="#carousel" data-slide="next">
                                <i class="fas fa-angle-double-right fa-5x" style="color: #00A9DE;"></i>
                            </span>
                            <button id="btn-finish" class="btn btn-success float-right" type="submit" style="display:none;">Terminer </button>
                        </div>
                    </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-2.2.4.min.js" integrity="sha256-BbhdlvQf/xTY9gja0Dq3HiwQF8LaCRTXxZKRutelT44=" crossorigin="anonymous"></script>
<script>
    var i = 1;
    $('.btn-carousel').on('click', function () {

        var id = $(this).attr('id');

        if( id == "btn-prev" && i > 1) i--;
        if( id == "btn-next" && i < 6) i++;

        if(i==1)
            $("#btn-prev").hide();
        else
            $("#btn-prev").show();

        if(i==6){
            $("#btn-next").hide();
            $("#btn-finish").show();
        }
        else{
            $("#btn-next").show();
            $("#btn-finish").hide();
        }

        $("#status").html(i + " / 6")
    })

</script>

<script>
    function playTextAudio(url){
        $('#wav_src').attr("src",url);

        $('#audio')[0].pause();
        $('#audio')[0].load();
        $('#audio')[0].play();
    }
</script>

<script>
    $('#btn-finish').on('click', function () {
        console.log("here")
        window.location.replace("/l/1/c");
    })
</script>

@endsection
