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
<div id="app" class="container-fluid">

    @include('layouts.topbar')

    <div>
        <main class="py-4 flex-grow-1" style="background: #FFF; border-radius: 50px;">
            @yield('content')
        </main>
    </div>
</div>

</body>
</html>
