
<link href="{{ asset('css/sidebar.css') }}" rel="stylesheet">

@php
    $newContent = app(App\Services\UserNewContentService::class)->getForUser(Auth::user());
@endphp


<nav id="sidebar">

    <img src="{{ asset('images/img/close-icon.svg') }}" class="close-icon">
    <img src="{{ asset('images/img/burger-icon.svg') }}" class="menu-icon">

    {{-- Map Icon  --}}
    <a href="/m" class="icon-wrapper">
        @if($newContent['mapa'] == 1)
            <img src="{{ asset('images/img/info-icon.png') }}" srcset="{{ asset('images/img/info-icon@2x.png') }} 2x, {{ asset('images/img/info-icon@3x.png') }} 3x" class="info-icon">
        @endif
        <img src="{{ asset('images/img/mapa-icon.png') }}" srcset="{{ asset('images/img/mapa-icon@2x.png') }} 2x, {{ asset('images/img/mapa-icon@3x.png') }} 3x" class="icon">
        <span class="icon-label">Mapes</span>
    </a>

    {{-- Play Icon --}}
    <a href="/v" class="icon-wrapper">
        @if($newContent['veure'] == 1)
            <img src="{{ asset('images/img/info-icon.png') }}" srcset="{{ asset('images/img/info-icon@2x.png') }} 2x, {{ asset('images/img/info-icon@3x.png') }} 3x" class="info-icon">
        @endif
        <img src="{{ asset('images/img/veure-icon.png') }}" srcset="{{ asset('images/img/veure-icon@2x.png') }} 2x, {{ asset('images/img/veure-icon@3x.png') }} 3x" class="icon">
        <span class="icon-label">Veure</span>
    </a>


    {{-- Sound Icon --}}
    <a href="/e" class="icon-wrapper">
        @if($newContent['escoltar'] == 1)
            <img src="{{ asset('images/img/info-icon.png') }}" srcset="{{ asset('images/img/info-icon@2x.png') }} 2x, {{ asset('images/img/info-icon@3x.png') }} 3x" class="info-icon">
        @endif
        <img src="{{ asset('images/img/escoltar-icon.png') }}" srcset="{{ asset('images/img/escoltar-icon@2x.png') }} 2x, {{ asset('images/img/escoltar-icon@3x.png') }} 3x" class="icon">
        <span class="icon-label">Escoltar</span>
    </a>

    {{-- Bonus Icon --}}
    <a href="/b" class="icon-wrapper">
        @if($newContent['bonus'] == 1)
            <img src="{{ asset('images/img/info-icon.png') }}" srcset="{{ asset('images/img/info-icon@2x.png') }} 2x, {{ asset('images/img/info-icon@3x.png') }} 3x" class="info-icon">
        @endif
        <img style="width:40px;" src="{{ asset('images/img/bonus-icon.png') }}" srcset="{{ asset('images/img/bonus-icon@2x.png') }} 2x, {{ asset('images/img/bonus-icon@3x.png') }} 3x" class="icon">
        <span class="icon-label">Bonus</span>
    </a>

</nav>

<script>
    $('.close-icon, .menu-icon').on('click', function() {
        $(".sidebar-wrapper").toggleClass("sidebar-wrapper-collapsed");
    });
</script>
