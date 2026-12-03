@php

$level = intval($level);
$step = intval($step);
@endphp

@extends('layouts.level', ['level' => $level])

@section('content')
    @desktop
        <div class="container-fluid">
            <h2 style="color:#74c6cf; font-weight:bold;">Mapa {{ $mapes[$level - 1] }}</h2>
            <div class="row">
                <div class="col-md-8">
                    <div style="position:relative;">
                        <object type="image/svg+xml" data="{{ asset("storage/l$level/maps/$step.svg") }}"></object>
                    </div>
                </div>

            </div>
        </div>
    @elsedesktop
        <style>
            #map {
                height: 100%;
            }
        </style>

        <div id="map-container-parent" style="height: 100%; width: 100%; position: relative;">
            <div id="zoom-buttons" class="d-flex flex-column" style="position: absolute; z-index: 5; right: 8px; top: 8px;"
                data-control-width="40" data-control-height="81">
                <div>
                    <button id="zoom-in-button" type="button" class="btn btn-link">
                        <img style="height: 18px; width: 18px;"
                            src="data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20viewBox%3D%220%200%2018%2018%22%3E%3Cpath%20fill%3D%22%23666%22%20d%3D%22M18%207h-7V0H7v7H0v4h7v7h4v-7h7z%22/%3E%3C/svg%3E"
                            alt="">
                    </button>
                </div>
                <div
                    style="position: relative; overflow: hidden; width: 30px; height: 1px; margin: 0px 5px; background-color: rgb(230, 230, 230); top: 0px;">
                </div>
                <div>
                    <button id="zoom-out-button" type="button" class="btn btn-link">
                        <img style="height: 18px; width: 18px;"
                            src="data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20viewBox%3D%220%200%2018%2018%22%3E%3Cpath%20fill%3D%22%23666%22%20d%3D%22M0%207h18v4H0V7z%22/%3E%3C/svg%3E"
                            alt="">
                    </button>
                </div>
            </div>

            <div id="map-container" style="overflow: auto; width: 100%; height: 100%;">
                {!! file_get_contents("storage/l$level/maps/$step.svg") !!}
            </div>
        </div>
    @enddesktop
@endsection

@handheld
    @section('before-end-body')
        <script>
            var zooming = false;
            var initialMapHeight = 0;

            $('#zoom-in-button').click(function() {
                zoom(1.2);
            })

            $('#zoom-out-button').click(function() {
                zoom(0.8);
            })

            $(document).ready(function() {
                initialMapHeight = $("svg").height();
                $('#map-container').scrollLeft($("svg").width() / 4);
            });

            function zoom(amount) {

                if (zooming)
                    return;

                zooming = true;

                var newHeight = $("svg").height() * amount;

                if (newHeight < initialMapHeight) {
                    newHeight = initialMapHeight;
                }

                if (newHeight > initialMapHeight * 2) {
                    newHeight = initialMapHeight * 2;
                }

                if (newHeight != $("svg").height()) {
                    // resize image
                    $("svg").animate({
                        height: newHeight
                    }, 350)
                }

                setTimeout(function() {
                    zooming = false;
                }, 350)

            }
        </script>
    @endsection
@endhandheld
