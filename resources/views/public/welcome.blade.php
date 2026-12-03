<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ADIU.CAT</title>
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,600" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-78GG9E8WNS"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-78GG9E8WNS');
    </script>


    <style>
        #demarrer-btn {
            color: #FFF !important;
            font-weight: bold;
            border: 4px solid #FFF !important;
            padding: 16px 64px;
        }

        #demarrer-btn:hover {
            background: rgba(255, 255, 255, 1);
            color: #38c7cf !important;
        }

        #soutenir-btn {
            color: #38c7cf !important;
            font-weight: bold;
            border: 4px solid #38c7cf !important;
            padding: 16px 64px;
        }

        #soutenir-btn:hover {
            background: #38c7cf !important;
            color: #FFF !important;
        }

        #second-principal-row .row {
            margin-top: 16px;
            margin-bottom: 16px;
        }

        #footer a {
            color: #FFF;
        }

        #footer a:hover {
            color: #a0f8fd;
            font-weight: 500;
            text-decoration: none;
        }

        body {
            font-family: "Inter", sans-serif;
        }

        .carousel-indicators li {
            background-color: #AAA;
            width: 15px;
            height: 15px;
            border-radius: 15px;
            border: 1px solid rgba(0, 0, 0, 0);
        }

        .carousel-indicators li.active {
            background-color: #38c7cf;
        }

        .row.carousel-inner {
            height: 370px;
        }

        /* TAB */
        @media only screen and (max-width: 768px) {
            .row.carousel-inner {
                height: 520px;
            }

            .row.carousel-inner img {
                height: 230px;
                margin: auto;
                display: block;
            }
        }

        /* MOBILE */
        @media only screen and (max-width: 576px) {
            .row.carousel-inner {
                height: 500px;
            }

            .row.carousel-inner img {
                height: 200px;
                margin: auto;
                display: block;
            }
        }
    </style>

    <style>
        .video-version {
            border: 1px solid #FFF;
            color: #000;
            margin: 8px;
            padding: 8px 32px;
            border-radius: 20px;
            display: inline-block;
            text-align: center;
            cursor: pointer;
            font-size: 18px;
        }

        .video-version.selected {
            background: #FFF;
            color: #74c6cf;
            font-weight: 500;
        }

        .hidden {
            display: none;
        }
    </style>

</head>

<body>
    <div class="container-fluid" style="border-right: 1px solid rgba(0,0,0,0.1); border-left: 1px solid rgba(0,0,0,0.1);">

        <div class="row"
            style="padding-bottom: 128px; padding-top: 18px; background: url({{ asset('images/welcome-top.jpg') }}); background-size: cover; background-repeat: no-repeat;">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-3 offset-md-1">
                        <img src="{{ asset('images/logo-blanc.png') }}" style="height: 50px;" />
                    </div>
                    <div class="col-md-7 d-flex align-items-center justify-content-end">
                        <?php if (Auth::check()) {?>
                        <a href="{{ route('dashboard') }}" style="color: #FFF;">@lang('Dashboard')</a>
                        <?php } else {?>
                        <img src="{{ asset('images/img/iconmonstr-user-white.svg') }}" style="margin-right: 8px;" />
                        <a href="{{ route('login') }}" style="color: #FFF;">Se connecter</a>
                        <a href="{{ route('register') }}" style="margin-left: 10px; color: #FFF;">S'inscrire</a>
                        <?php }?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12"
                        style="text-align: center; font-weight:bold; font-size:32px; color:#FFF; margin-top:300px;">
                        Parler catalan n’a jamais été aussi facile !
                    </div>
                </div>
                <div class="row" style="color:#FFF;">
                    <div class="col-md-12">
                        <div style="text-align: center; margin-top:32px; font-size:16px;">
                            Adiu.cat est un outil très souple qui permet d’apprendre le catalan gratuitement sous <br />
                            la forme d’un jeu. À partir de 5 minutes par jour, progressez à votre rythme et
                            laissez-<br />
                            vous guider dans vos premiers pas vers l’apprentissage du catalan. On se connecte et <br />
                            on démarre avec de l’image et du son. C’est vraiment facile et amusant.
                        </div>
                    </div>
                </div>
                <div class="row" style="color:#FFF; text-align:center; padding-top:32px;">
                    <div class="col-md-12">
                        <a id="demarrer-btn" href="{{ url('/dashboard') }}" type="button"
                            class="btn btn-outline-secondary btn-lg">
                            Démarrer
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div id="second-principal-row" class="row">
            <div class="col">
                <div id="carouselExampleIndicators" class="container carousel slide" data-ride="carousel">
                    <div class="row carousel-inner">
                        <div class="col-md-12 carousel-item active">
                            <div class="row">
                                <div class="col-md-6">
                                    <img src="{{ asset('images/welcome-s21.jpg') }}" style="max-width: 100%;" />
                                </div>
                                <div class="col-md-6 d-flex flex-column justify-content-center"
                                    style="font-size: 0.92rem;">
                                    <p>ADIU.CAT</p>
                                    <p style="font-weight: bold; font-size: 1.7rem;">Allez à l’essentiel</p>
                                    <div
                                        style="display: inline-block; width:70px; height:5px; background: #74c6cf; margin-bottom:16px;">
                                    </div>
                                    <p>Des quizz, des phrases à trous, des QCM, des mots mêlés, un imagier sonore, une
                                        vidéothèque de tutoriels et des bonus qui vous permettent d’apprendre en allant
                                        à
                                        l’essentiel.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 carousel-item">
                            <div class="row">
                                <div class="col-md-6">
                                    <img src="{{ asset('images/welcome-s23.png') }}" style="max-width: 100%;" />
                                </div>
                                <div class="col-md-6 d-flex flex-column justify-content-center"
                                    style="font-size: 0.92rem;">
                                    <p>ADIU.CAT</p>
                                    <p style="font-weight: bold; font-size: 1.7rem;">Embarquer dans un voyage virtuel
                                    </p>
                                    <div
                                        style="display: inline-block; width:70px; height:5px; background: #74c6cf; margin-bottom:16px;">
                                    </div>
                                    <p>Adiu.cat vous embarque dans un voyage virtuel vers l’apprentissage du catalan.
                                        C’est
                                        un jeu de l’oie en 7 étapes, accompagné d’un GPS qui vous guide vers des
                                        situations
                                        de la vie réelle.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 carousel-item">
                            <div class="row">
                                <div class="col-md-6 col-xs-12">
                                    <img src="{{ asset('images/welcome-s22.png') }}" style="max-width: 100%;" />
                                </div>
                                <div class="col-md-6 col-xs-12 d-flex flex-column justify-content-center"
                                    style="font-size: 0.92rem;">
                                    <p>ADIU.CAT</p>
                                    <p style="font-weight: bold; font-size: 1.7rem;">Où que vous soyez</p>
                                    <div
                                        style="display: inline-block; width:70px; height:5px; background: #74c6cf; margin-bottom:16px;">
                                    </div>
                                    <p>Où que vous soyez, apprenez le catalan à votre rythme.
                                        Adiu.cat est disponible en ligne sur tous vos appareils et c’est gratuit !
                                        Connectez-vous avec votre adresse email et laissez-vous guider.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <ol class="carousel-indicators">
                            <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                            <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                            <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
                        </ol>
                    </div>
                </div>
                <div class="container">
                    <div class="row" style="padding: 0 !important; margin: 64px auto;">
                        <div class="col" style="padding: 0 !important;">
                            <img class="d-none d-md-block" src="{{ asset('images/welcome-ads-2.jpg') }}"
                                style="max-width: 100%;" />
                            <img class="d-md-none" src="{{ asset('images/welcome-ads-2-mobile.png') }}"
                                style="max-width: 100%; display: block; margin: auto;" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row" style="background-color: #38c7cf; text-align:center; font-size:1.3rem; padding: 64px 15px;">
            <div class="col">
                <p>EN VIDÉO</p>
                <p style="font-weight: bold; color:#FFF; font-size:2rem;">3 minutes pour tout comprendre</p>
                <div class="row">
                    <div class="col-md-10 offset-md-1 col-lg-6 offset-lg-3">
                        <video id="player-vo" controls width="100%">
                            <source src="{{ asset('storage/videos/tutorial presentacio v5 CAT.mp4') }}"
                                type="video/mp4">
                        </video>
                        <video id="player-vf" class="hidden" controls width="100%">
                            <source src="{{ asset('storage/videos/tutorial presentacio v5 FR.mp4') }}"
                                type="video/mp4">
                        </video>
                        <div style="text-align:right;">
                            <div class="video-version selected" data-player="player-vo"
                                data-src="{{ asset('storage/videos/tutorial presentacio v5 CAT.mp4') }}">
                                VO
                            </div>
                            <div class="video-version" data-player="player-vf"
                                data-src="{{ asset('storage/videos/tutorial presentacio v5 FR.mp4') }}">
                                VF
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <div class="container" style="padding: 64px 15px;">
                    <div class="row justify-content-center" style="font-size:1.3rem; margin-bottom:32px;">
                        NOS PARTENAIRES
                    </div>
                    <div class="row d-flex justify-content-center">
                        <div style="margin-bottom: 24px;"
                            class="col-8 col-md-2 d-flex justify-content-center align-items-center">
                            <img src="{{ asset('images/ople.svg') }}" style="max-width: 100%;" />
                        </div>
                        {{-- <div style="margin-bottom: 24px;"
                            class="col-8 col-md-2 d-flex justify-content-center align-items-center">
                            <img src="{{ asset('images/plata.svg') }}" style="max-width: 100%;" />
                        </div> --}}
                        <div style="margin-bottom: 32px;"
                            class="col-8 col-md-2 d-flex justify-content-center align-items-center">
                            <img src="{{ asset('images/omnium.jpg') }}" style="max-width: 100%;" />
                        </div>
                        <div style="margin-bottom: 32px;"
                            class="col-8 col-md-2 d-flex justify-content-center align-items-center">
                            <img src="{{ asset('images/fundacio.jpg') }}" style="max-width: 100%;" />
                        </div>
                        <div
                            class="col-8 col-md-2 d-flex justify-content-center align-items-center">
                            <img src="{{ asset('images/occitani.png') }}" style="max-width: 100%;" />
                        </div>
                    </div>
                    <div class="row" style="text-align:center; padding-top:48px;">
                        <div class="col-md-12">
                            <a id="soutenir-btn" href="mailto:ampliproductora@gmail.com" type="button"
                                class="btn btn-outline-secondary btn-lg">
                                Soutenir le projet
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="footer" class="row" style="color: #FFF; background: #363636; padding: 32px 0;">
            <div class="col" style="text-align: center;">
                <img src="{{ asset('images/logo-blanc.png') }}" style="height: 50px; margin-bottom: 50px;" />
                <p style="height: 50px; margin-bottom: 32px;">
                    <a href="cgu" target="_blank">CGU</a> |
                    <a href="politique" target="_blank">Politique de confidentialité</a> |
                    Contact |
                    Qui sommes-nous
                </p>
                <p>©2021 Ampliproductora</p>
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

</body>

</html>
