<nav class="navbar navbar-expand-md navbar-light bg-white" style="padding-left: 0;">
    <div class="container-fluid" style="padding-left: 0;">

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <!-- Left Side Of Navbar -->
            <ul class="navbar-nav mr-auto">
                @guest
                    <a class="navbar-brand" href="{{ url('/') }}">
                        <img src="{{ asset('images/img/logo-cat-noir.png') }}"
                            srcset="{{ asset('images/img/logo-cat-noir@2x.png') }} 2x, {{ asset('images/img/logo-cat-noir@3x.png') }} 3x"
                            class="info-icon" />
                    </a>
                @else
                    <a class="navbar-brand" href="{{ url('/dashboard') }}">
                        <img src="{{ asset('images/img/logo-cat-noir.png') }}"
                            srcset="{{ asset('images/img/logo-cat-noir@2x.png') }} 2x, {{ asset('images/img/logo-cat-noir@3x.png') }} 3x"
                            class="info-icon" />
                    </a>
                @endguest
            </ul>

            <!-- Right Side Of Navbar -->
            <ul class="navbar-nav ml-auto">
                <!-- Authentication Links -->
                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                    </li>
                    @if (Route::has('register'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                        </li>
                    @endif
                @else
                    <li>
                        <img src="{{ asset('images/img/iconmonstr-user-1.svg') }}" class="iconmonstr-user-1">
                    </li>
                    <li style="padding-top:5px;">
                        {{ Auth::user()->name }}
                    </li>
                    <li>
                        <div style="height: 32px; width:2px; background-color:#74c6cf; margin: 0 16px;"></div>
                    </li>
                    <li style="padding-top:5px;">
                        <a href="{{ route('logout') }}" style="text-decoration: none; color:#333 !important;"
                            onclick="event.preventDefault();
                                                             document.getElementById('logout-form').submit();">
                            {{ __('Tanca la sessió') }}
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>
