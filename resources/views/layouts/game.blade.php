@extends('layouts.level',array('level' => $level))

@section('content')

    @yield('content')

@endsection

@section('before-end-body')

    <script>
        var numberOfExercises = {{ count($exercices) }};
    </script>
    <script src="{{ asset('js/games.js') }}" defer></script>

    <form action="/r" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="level">
        <input type="hidden" name="step">
        <input type="hidden" name="mark">
        <input type="hidden" name="total">
    </form>

    <script type="text/javascript">

        level   = {{ $level }};
        step    = {{ $step }};

        $('#btn-finish').on('click', function() {

            total   =   $('.carousel-item').length;
            mark    =   $('.selected-answer[data-correct="true"]').length;

            $('input[name="level"]').val(level);
            $('input[name="step"]').val(step);
            $('input[name="mark"]').val(mark);
            $('input[name="total"]').val(total);
            $('form').submit();

        })

    </script>

@endsection

