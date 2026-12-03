
<link href="{{ asset('css/sidebar.css') }}" rel="stylesheet">

@php
    $newContent = app(App\Services\UserNewContentService::class)->getForUser(Auth::user());
@endphp


<nav id="sidebar-mobile" class="w-100">
    <div id="close-icon-wrapper" class="d-flex pt-3 align-items-center w-100">
        <img src="{{ asset('images/img/close-icon.svg') }}" class="close-icon">
        <div class="flex-grow-1" style="text-align: center;">
            <img src="{{ asset('images/logo-blanc.png') }}" style="height: 60px;">
        </div>
    </div>

    <div id="menu-icon-wrapper" class="d-flex align-items-center justify-content-start w-100">
        <img src="{{ asset('images/img/burger-icon.svg') }}" class="menu-icon" style="margin-top: 16px;">
        <div class="flex-grow-1" style="text-align: center;">
            <img src="{{ asset('images/logo-cat-noir@2x.png') }}" style="height: 50px;">
        </div>
    </div>

    <div id="user-info" class="d-flex justify-content-center" style="margin-top: 48px;">
        <ul class="navbar-nav" style="text-align: center;">
            <li>
                <img src="{{ asset('images/img/iconmonstr-user-1.svg') }}" class="iconmonstr-user-1">
            </li>
            <li style="padding-top:5px;">
                {{ Auth::user()->name }}
            </li>
            <li style="padding-top:5px;">
                <a href="{{ route('logout') }}" style="text-decoration: none; color:#333 !important;" onclick="event.preventDefault();
                                                             document.getElementById('logout-form').submit();">
                    {{ __('Tanca la sessió') }}
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li>
        </ul>
    </div>

    {{-- Map Icon  --}}
    <a href="/m" class="icon-wrapper">
        @if($newContent['mapa'] == 1)
            <img src="{{ asset('images/img/info-icon.png') }}" srcset="{{ asset('images/img/info-icon@2x.png') }} 2x, {{ asset('images/img/info-icon@3x.png') }} 3x" class="info-icon">
        @endif
        <img src="{{ asset('images/img/mapa-icon.png') }}" srcset="{{ asset('images/img/mapa-icon@2x.png') }} 2x, {{ asset('images/img/mapa-icon@3x.png') }} 3x" class="icon">
        <span class="icon-label">Mapa</span>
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
