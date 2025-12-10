<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1, user-scalable=no">
        <title>@yield('title') - FAC Immobilier</title>

        <!-- leaflet link -->
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
        <!-- link swiper js -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
        <!-- bootstrap link -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- font awesome  -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
        <link rel="stylesheet" href="{{ url('assets/front/css/style.css')}}">
        <link rel="icon" type="image/png" sizes="48x48" href="{{ url('assets/front/image/favicon.ico') }}">
    </head>
    <body>
        <header id="nav">
            <nav class="navbar">
                <div class="logo">
                    <a href="{{ route('accueil') }}"><img id="logo" src="{{ url('assets/front/image/immo-blanc.png')}}" alt="Logo Immobilier"></a>
                </div>
                <ul class="nav-links">
                    <li class="{{ Route::is('accueil') ? 'active' : '' }} hover-effect"><a href="{{ route('accueil') }}">ACCUEIL</a></li>
                    <li class="{{ Route::is('apropos') ? 'active' : '' }} hover-effect"><a href="{{ route('apropos') }}">A PROPOS</a></li>
                    <li class="{{ Route::is('offres') ? 'active' : '' }} hover-effect"><a href="{{ route('offres') }}">OFFRES</a></li>
                    <li class="{{ Route::is('services') ? 'active' : '' }} hover-effect"><a href="{{ route('services') }}">SERVICES</a></li>
                    <li class="{{ Route::is('conseils') ? 'active' : '' }} hover-effect"><a href="{{ route('conseils') }}">CONSEIL</a></li>
                    <li class="{{ Route::is('contact') ? 'active' : '' }} hover-effect"><a href="{{ route('contact') }}">CONTACT</a></li>
                </ul>
                <div class="fas fa-bars" id="menu-btn"></div>
                <div class="quote-btn">
                    <a href="{{ route('contact') }}#devis">OBTENIR UN DEVIS</a>
                </div>
            </nav>
            <div class="overlays" id="overlays"></div>
        </header>

        @yield('content')

        <footer>
            <div class="wraps">
                <div class="logoF">
                    <a href="{{ route('accueil') }}"><img src="{{ url('assets/front/image/immo-blanc.png')}}" alt=""></a>
                </div>
                <div class="menu">
                    <ul class="nav-link">
                        <li class="{{ Route::is('accueil') ? 'active' : '' }}"><a href="{{ route('accueil') }}">ACCUEIL</a></li>
                        <li class="{{ Route::is('apropos') ? 'active' : '' }}"><a href="{{ route('apropos') }}">A PROPOS</a></li>
                        <li class="{{ Route::is('offres') ? 'active' : '' }}"><a href="{{ route('offres') }}">OFFRES</a></li>
                        <li class="{{ Route::is('services') ? 'active' : '' }}"><a href="{{ route('services') }}">SERVICES</a></li>
                        <li class="{{ Route::is('conseils') ? 'active' : '' }}"><a href="{{ route('conseils') }}">CONSEIL</a></li>
                        <li class="{{ Route::is('contact') ? 'active' : '' }}"><a href="{{ route('contact') }}">CONTACT</a></li>
                    </ul>
                </div>
                <div class="info1">
                    <div class="lieu">
                        <i class="fas fa-map-marker-alt me-1"></i>
                        <p>Angré Nouveau CHU</p>
                    </div>
                    <p>|</p>
                    <div class="mail">
                        <i class="fas fa-envelope me-1"></i>
                        <p>infos@fac-immo.com</p>
                    </div>
                    <p>|</p>
                    <div class="phone">
                        <i class="fas fa-phone"></i>
                        <p>+225 07 07 49 47 72</p>
                    </div>
                </div>
                <div class="end1">
                    <a href="https://www.facebook.com/FaciImmobiler" style="color: #fff" target="blank"><img src="{{ url('assets/front/image/ic_baseline-facebook.png')}}" alt="facebook"></a>
                    <a href="https://www.instagram.com/fac_immobilier" style="color: #fff" target="blank"><img src="{{ url('assets/front/image/uil_instagram-alt.png')}}" alt="instagram"></a>
                    <a href="" style="color: #fff" target="blank"><img src="{{ url('assets/front/image/mdi_youtube.png')}}" alt="facebook')}}"></a>
                </div>
            </div>
        
            <p class="copy" style="padding-bottom: 3rem;">&copy;2025 FAC Immobilier conçu par <a href="https://www.attouco.com/" style="text-decoration: none; color: white;">Firme Attou & Co</a></p>

        </footer>
        
        <!-- leaflet script -->
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
        <script src="{{ url('assets/front/js/map.js')}}"></script>
            <!-- swiper script -->
        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <script src="{{ url('assets/front/js/swiper.js')}}"></script>
            <!-- bootstrap script -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

        
        <script>
            window.addEventListener('scroll', () => {
            const navbar = document.getElementById('nav');
            const  logo = document.getElementById('logo')
            if (window.scrollY > 20) {
                navbar.classList.add('scrolled');
                logo.src = "{{ asset('assets/front/image/immo.png')}}"
            } else {
                navbar.classList.remove('scrolled');
                logo.src = "{{ asset('assets/front/image/immo-blanc.png') }}"
            }
        });
        </script>

        <script src="{{ url('assets/front/js/menu.js')}}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

        <script>
            AOS.init();
        </script>
    </body>
</html>


































{{-- <!DOCTYPE html>
<html lang="fr">
    <head>
        <title>@yield('title') | La FAC de l'Immobilier</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    </head>
    <body>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container">
                <a class="navbar-brand" href="{{ route('accueil') }}">FACIMMO</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('accueil') }}">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('apropos') }}">A Propos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('offres') }}">Offres</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('services') }}">Services</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('conseils') }}">Conseil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('contact') }}">Contact</a>
                        </li>
                    </ul>
                    
                </div>
            </div>
          </nav>

            <div class="container">
                @yield('content')
            </div>
       
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    </body>

</html> --}}