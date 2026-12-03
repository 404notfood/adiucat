<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ADIU.CAT - Maintenance</title>
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,600" rel="stylesheet">
    @vite('resources/sass/app.scss')

    <style>
        :root {
            --adiu-primary: #38c7cf;
            --adiu-dark: #363636;
            --adiu-white: #ffffff;
        }

        body {
            font-family: "Inter", sans-serif;
            color: var(--adiu-dark);
            background: #f7fbfc;
        }

        .maintenance-page {
            min-height: 100vh;
            border-right: 1px solid rgba(0, 0, 0, 0.1);
            border-left: 1px solid rgba(0, 0, 0, 0.1);
        }

        .maintenance-hero {
            min-height: calc(100vh - 176px);
            padding: 18px 15px 96px;
            color: var(--adiu-white);
            background:
                linear-gradient(180deg, rgba(20, 70, 78, 0.42), rgba(20, 70, 78, 0.82)),
                url({{ asset('images/welcome-top.jpg') }});
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .maintenance-logo {
            height: 50px;
        }

        .maintenance-card {
            max-width: 760px;
            margin: 160px auto 0;
            padding: 48px 56px;
            text-align: center;
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid rgba(255, 255, 255, 0.7);
            border-radius: 28px;
            box-shadow: 0 24px 70px rgba(0, 0, 0, 0.25);
            color: var(--adiu-dark);
        }

        .maintenance-label {
            display: inline-block;
            margin-bottom: 24px;
            padding: 8px 24px;
            color: var(--adiu-primary);
            font-size: 0.82rem;
            font-weight: bold;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            border: 2px solid var(--adiu-primary);
            border-radius: 999px;
        }

        .maintenance-title {
            margin-bottom: 24px;
            font-size: 2.3rem;
            font-weight: bold;
            line-height: 1.2;
        }

        .maintenance-divider {
            width: 70px;
            height: 5px;
            margin: 0 auto 28px;
            background: var(--adiu-primary);
        }

        .maintenance-text {
            margin-bottom: 0;
            color: #4f4f4f;
            font-size: 1.08rem;
            line-height: 1.8;
        }

        .maintenance-highlight {
            color: var(--adiu-primary);
            font-weight: bold;
        }

        .maintenance-footer {
            color: var(--adiu-white);
            background: var(--adiu-dark);
            padding: 32px 15px;
            text-align: center;
        }

        .maintenance-footer img {
            height: 50px;
            margin-bottom: 32px;
        }

        .maintenance-footer p {
            margin-bottom: 0;
        }

        @media only screen and (max-width: 768px) {
            .maintenance-card {
                margin-top: 96px;
                padding: 40px 32px;
            }

            .maintenance-title {
                font-size: 1.9rem;
            }
        }

        @media only screen and (max-width: 576px) {
            .maintenance-hero {
                min-height: calc(100vh - 160px);
                padding-bottom: 72px;
            }

            .maintenance-logo {
                display: block;
                margin: auto;
            }

            .maintenance-card {
                margin-top: 72px;
                padding: 32px 22px;
                border-radius: 20px;
            }

            .maintenance-title {
                font-size: 1.6rem;
            }

            .maintenance-text {
                font-size: 1rem;
            }
        }
    </style>
</head>

<body>
    <div class="container-fluid maintenance-page">
        <div class="row maintenance-hero">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-3 offset-md-1">
                        <img src="{{ asset('images/logo-blanc.png') }}" class="maintenance-logo" alt="ADIU.CAT">
                    </div>
                </div>

                <main class="maintenance-card" role="main">
                    <span class="maintenance-label">Maintenance</span>
                    <h1 class="maintenance-title">ADIU.CAT est momentanément indisponible</h1>
                    <div class="maintenance-divider"></div>
                    <p class="maintenance-text">
                        Nous effectuons actuellement une intervention technique afin d'améliorer votre expérience.
                        Le site sera de nouveau accessible dès que possible.
                        <br>
                        <span class="maintenance-highlight">Merci pour votre patience.</span>
                    </p>
                </main>
            </div>
        </div>

        <footer class="row maintenance-footer">
            <div class="col">
                <img src="{{ asset('images/logo-blanc.png') }}" alt="ADIU.CAT">
                <p>©2021 Ampliproductora</p>
            </div>
        </footer>
    </div>
</body>

</html>
