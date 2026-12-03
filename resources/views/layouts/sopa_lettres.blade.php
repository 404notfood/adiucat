@extends('layouts.level', ['level' => $level])

@section('content')

    <link href="{{ asset('css/wordfindgame.css') }}" rel="stylesheet" />

    <style>
        .selected {
            background: #000;
        }
    </style>

    @desktop
        <div class="container">
            <h2 style="color:#74c6cf; padding-left: 24px; margin: 32px 0 32px;">{{ $name }}</h2>
            <div class="row justify-content-center">
                <div class="col-md-10 col-xl-12">
                    <div style="text-align:center;">
                        <div id="grid"></div>
                        <div id="listContainer">
                            <h5>Sopa de lletres</h5>
                            <div id="list" class="row"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @elsedesktop
        <div style="overflow-x: hidden;">
            <h4 style="color:#74c6cf; padding-left: 24px; margin: 16px 0;">{{ $name }}</h4>
            <div style="text-align:center;">
                <div id="grid" class="grid" style="margin-top: 16px;"></div>
                <div id="listContainer" style="padding: 0 8px;">
                    <h5>Sopa de lletres</h5>
                    <div id="list" class="row"></div>
                </div>
            </div>
        </div>
    @enddesktop

    <form action="/r" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="level" value="{{ $level }}">
        <input type="hidden" name="step" value="{{ $step }}">
        <input type="hidden" name="mark" value="{{ $mark }}">
        <input type="hidden" name="total" value=" {{ $mark }}">
    </form>

@endsection

@section('before-end-body')

    <script>
        const rows = {{ $rows }};
        const cols = {{ $cols }};

        const words = {!! json_encode($words) !!};
        var wordsToFind = {!! json_encode($words) !!};

        const matrixX = 250;
        const matrixY = 10;
        const squareSize = 50;

        var matrix = {!! json_encode($matrix) !!};
    </script>

    <script type="text/javascript" src="{{ asset('js/word-search-game.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fastclick/1.0.6/fastclick.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@simonwep/selection-js/lib/selection.min.js"></script>

    <script>
        var selectionWord = "";

        function treatSelected(selected) {
            selection.push($(selected).attr('data-index'));
            if (selection.length > 2) {
                if ((selection[0] - selection[1]) == (selection[selection.length - 2] - selection[selection.length - 1])) {
                    $(selected).toggleClass('highlight');
                    selectionWord = selectionWord + $(selected).text().trim()
                } else {
                    selection.pop();
                    return;
                }
            } else {
                $(selected).toggleClass('highlight');
                selectionWord = selectionWord + $(selected).text().trim()
            }
            // Toggle highlight to box on click

            foundWordIndex = wordsToFind.indexOf(selectionWord);
            if (foundWordIndex > -1) {

                selection.forEach(function(el) {
                    $("#box-" + el).removeClass('highlight').addClass('found');
                });
                $('.box').removeClass('highlight');
                $('.word:contains("' + selectionWord + '")').addClass('found');

                selection = [];
                selectionWord = "";
                wordsToFind.splice(foundWordIndex, 1);
                // Word is fully highlighted, remove highlight and add class fount-colorArray
                //$box.removeClass('highlight').addClass('found-' + colors[found]);
                // Add found class to the list item that contains "word"

                if (wordsToFind.length == 0) {
                    // alert("Félicitations");
                    $('form').submit();
                }
            }
        }

        const selectionPlug = new SelectionArea({
            container: 'body',
            selectionAreaClass: 'grid',
            document: window.document,
            startareas: ['#grid'],
            boundaries: ['#grid'],
            selectables: [".box"],
            features: {
                touch: true,
                range: true,
                singleTap: {
                    allow: true,
                    intersect: 'native'
                }
            },
            behaviour: {
                overlap: 'invert',
                intersect: 'touch',
                startThreshold: 10,
                scrolling: {
                    manualScrollSpeed: 750,
                    speedDivider: 10,
                }
            },

        });

        selectionPlug.on('move', ({
            store: {
                changed: {
                    removed,
                    added
                }
            }
        }) => {

            // Add a custom class to the elements that where selected.
            for (const el of added) {
                //el.classList.add('selected');
                treatSelected(el);
            }

            // Remove the class from elements that where removed
            // since the last selection
            for (const el of removed) {
                el.classList.remove('selected');
            }

        }).on('stop', ({
            inst
        }) => {
            $('.box').removeClass('selected');
            selectionWord = "";
            $('.box').removeClass('highlight');
            selection = [];
        });
    </script>
@endsection
