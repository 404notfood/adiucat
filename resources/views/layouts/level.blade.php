<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'ADIU.CAT') }}</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
</head>

<body style="background: #FFF;">
    @desktop
        <div id="app" class="container-fluid" style="padding: 0;">
            <div style="display: flex; flex-direction:row;">
                @guest
                @else
                    <div class="sidebar-wrapper">
                        @include('layouts.sidebar')
                    </div>
                @endguest

                <div style="flex-grow:1;  padding: 0 16px 32px 32px;">
                    @include('layouts.topbar')
                    @yield('content')
                </div>

            </div>
        </div>
    @elsedesktop
        <div id="app" style="overflow: hidden; display: flex; flex-direction: column; height: 100vh;">
            @guest
            @else
                <div class="sidebar-wrapper sidebar-wrapper-collapsed sidebar-wrapper-mobile">
                    @include('layouts.sidebar-mobile')
                </div>
                <div style="flex-grow:1; overflow: auto;">
                    @yield('content')
                </div>
            @endguest
        </div>
    @enddesktop
    @yield('before-end-body')
</body>

</html>
