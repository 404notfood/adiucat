
<style>

    .equalizer {
        margin: 0 5px;
        height: 100%;
        width: auto;
        /* generates a random number in the range 430 - 500*/
        /* adds random animation durations to for up 20 bars; for more, change 20 to a higer value (below) */;
    }

    .equalizer span {
        position: relative;
        float: left;
        background-color: #b4e4e9;
        height: 100%;
        margin-left: 1px;
        margin-right: 1px;
        width: 2px;
    }

    .equalizer .bar {
        animation: jump 0ms -800ms linear infinite alternate;
    }

    @keyframes jump {
        0% {
            height: 30%;
        }

        100% {
            top: -5%;
            height: 90%;
        }
    }

    .equalizer .bar:nth-child(1) {
        animation-duration: 495ms;
    }

    .equalizer .bar:nth-child(2) {
        animation-duration: 438ms;
    }

    .equalizer .bar:nth-child(3) {
        animation-duration: 499ms;
    }

    .equalizer .bar:nth-child(4) {
        animation-duration: 437ms;
    }

    .equalizer .bar:nth-child(5) {
        animation-duration: 494ms;
    }

    .equalizer .bar:nth-child(6) {
        animation-duration: 459ms;
    }

    .equalizer .bar:nth-child(7) {
        animation-duration: 453ms;
    }

    .equalizer .bar:nth-child(8) {
        animation-duration: 449ms;
    }

    .equalizer .bar:nth-child(9) {
        animation-duration: 472ms;
    }

    .equalizer .bar:nth-child(10) {
        animation-duration: 465ms;
    }

    .equalizer .bar:nth-child(11) {
        animation-duration: 448ms;
    }

    .equalizer .bar:nth-child(12) {
        animation-duration: 500ms;
    }

    .equalizer .bar:nth-child(13) {
        animation-duration: 490ms;
    }

    .equalizer .bar:nth-child(14) {
        animation-duration: 468ms;
    }

    .equalizer .bar:nth-child(15) {
        animation-duration: 491ms;
    }

    .equalizer .bar:nth-child(16) {
        animation-duration: 496ms;
    }

    .equalizer .bar:nth-child(17) {
        animation-duration: 498ms;
    }

    .equalizer .bar:nth-child(18) {
        animation-duration: 469ms;
    }

    .equalizer .bar:nth-child(19) {
        animation-duration: 455ms;
    }

    .equalizer .bar:nth-child(20) {
        animation-duration: 493ms;
    }

    .equalizer .bar:nth-child(21) {
        animation-duration: 465ms;
    }

    .equalizer .bar:nth-child(22) {
        animation-duration: 448ms;
    }

    .equalizer .bar:nth-child(23) {
        animation-duration: 500ms;
    }

    .equalizer.paused .bar {
        animation-play-state: paused;
    }

</style>

<div id="{{ $equalizerId }}" class="equalizer paused" style="display: flex; align-items: center;">
    <span data-height="5"></span>
    <span data-height="20"></span>
    <span data-height="30"></span>
    <span data-height="20"></span>
    <span data-height="40"></span>
    <span data-height="50"></span>
    <span data-height="70"></span>
    <span data-height="50"></span>
    <span data-height="30"></span>
    <span data-height="40"></span>
    <span data-height="20"></span>
    <span data-height="5"></span>
    <span data-height="20"></span>
    <span data-height="30"></span>
    <span data-height="20"></span>
    <span data-height="40"></span>
    <span data-height="50"></span>
    <span data-height="70"></span>
    <span data-height="50"></span>
    <span data-height="30"></span>
    <span data-height="40"></span>
    <span data-height="20"></span>
    <span data-height="5"></span>
</div>

<script>

    var playing = false;

    $('#{{ $equalizerId }} span').each(function (i) {
        $(this).removeClass('bar');
        $(this).height($(this).data('height') + "%");
        $(this).css('top', '0px')
    });

    function activateEqualizer(equalizerId){
        $('#'+equalizerId).removeClass('paused');
        $('#'+equalizerId + ' span').each(function () {
            $(this).addClass('bar');
        });
    }

    function stopEqualizer(equalizerId){
        $(equalizerId).addClass('paused');
        $(equalizerId + ' span').each(function () {
            $(this).removeClass('bar');
            $(this).height($(this).data('height') + "%");
            $(this).css('top', '0px')
        });
    }

</script>
