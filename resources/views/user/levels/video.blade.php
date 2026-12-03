@php
$level = 1;

$videos = config('tutos');

$video = $videos[$index];

@endphp
@extends('layouts.level', ['level' => $level])

@section('content')
    <style>
        .video-version {
            border: 1px solid #74c6cf;
            color: #000;
            margin: 8px;
            padding: 8px 24px;
            border-radius: 20px;
            display: inline-block;
            text-align: center;
            cursor: pointer;
        }

        .video-version.selected {
            border: none;
            background: #74c6cf;
            color: #FFF;
        }

        .hidden {
            display: none;
        }
    </style>

    <h2 style="color:#74c6cf; font-weight:bold;">{{ $video['name'] }}</h2>
    <div class="row">
        <div class="col-md-10 offset-md-1 col-lg-8 offset-lg-2">
            <video id="player-vo" controls width="100%">
                <source src="{{ asset('storage/videos/' . $video['files']['VO']) }}" type="video/mp4">
            </video>
            <video id="player-vostfr" class="hidden" controls width="100%">
                <source src="{{ asset('storage/videos/' . $video['files']['VOSTFR']) }}" type="video/mp4">
            </video>
            <video id="player-vf" class="hidden" controls width="100%">
                <source src="{{ asset('storage/videos/' . $video['files']['VF']) }}" type="video/mp4">
            </video>
            <div style="text-align:right;">
                <div class="video-version selected" data-player="player-vo"
                    data-src="{{ asset('storage/videos/' . $video['files']['VO']) }}">
                    VO
                </div>
                <div class="video-version" data-player="player-vostfr"
                    data-src="{{ asset('storage/videos/' . $video['files']['VOSTFR']) }}">
                    VOSTFR
                </div>
                <div class="video-version" data-player="player-vf"
                    data-src="{{ asset('storage/videos/' . $video['files']['VF']) }}">
                    VF
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        $(document).ready(function() {

            $(".video-version").click(function() {
                playerId = $(this).attr("data-player");
                $("video").addClass("hidden");
                $('#' + playerId).removeClass('hidden');
                $('video').trigger('pause');

                $('.video-version').removeClass('selected');
                $(this).addClass("selected");
            });

        });
    </script>
@endsection
