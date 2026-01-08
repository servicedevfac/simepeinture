<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1, user-scalable=no">

    <!-- Meta description dynamique -->
    <meta name="description" content="@yield('meta-description', 'Bienvenue sur notre site de vente et fabrication de peintures sur mesure. Découvrez nos produits de qualité pour tous vos projets de décoration et rénovation, avec conseils personnalisés et livraison rapide.')">

    <!-- Meta Keywords -->
    <meta name="keywords" content="@yield('meta-keywords', 'sime, simepeinture, peinture')">

    <!-- Meta Robots -->
    <meta name="robots" content="index, follow">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ url('assets/frontend/css/style.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    {{-- <meta property="og:title" content="{{ $produits->nomproduit }}" />
    <meta property="og:image" content="{{ asset('/' . $produits->imgproduit) }}" />
    <meta property="og:description" content="Peinture mate à base de copolymère acrylique, idéale pour l'intérieur et l'extérieur." />
    <meta property="og:url" content="{{ url()->current() }}" /> --}}

    <meta property="og:title" content="@yield('nomproduit')"/>
    <meta property="og:image" content="@yield('imgproduit')"/>
    <meta property="og:description" content="@yield('description')"/>
    <meta property="og:url" content="{{ url()->current() }}"/>


    <title>@yield('title') | SIME Peinture</title>
    <link rel="icon" type="image/png" sizes="48x48" href="{{ url('assets/frontend/image/favicon.ico') }}">
    
</head>
<body>
    <header>
        <div class="contain1">
            <div class="first">

                <div class="first1">
                    <div class="phone">
                        <i class="fas fa-map-marker-alt"></i>
                        <h6>Riviera Palmeraie, rosiers programme 1, Barrière 3
                        </h6> 
                    </div>
                    <div class="hour">
                        <i class="fas fa-phone"></i>
                        <h6>(+225) 27 22 37 51 80 / 07 02 00 00 04</h6>
                    </div>
                </div>
                
                <div class="icones">
                    <a href="https://www.facebook.com/profile.php?id=61569201705104" target="_blank" style="color: #fff"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/simepeinture/" target="_blank" style="color: #fff"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.tiktok.com/@sime.peinture.ci" style="color: #fff" target="_blank"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>
        </div>
        <div class="contain2">
            <div class="second">
                <div class="logo">
                    <a href="{{ route('accueil') }}"><img src="{{ url('assets/frontend/image/logosime.png') }}" alt="logo de sime"></a>
                </div>
                <div class="menu">
                    <ul  class="list">
                        <li><a href="{{ route('accueil') }}" class="{{ Route::is('accueil') ? 'active' : '' }}">ACCUEIL</a></li>
                        <li><a href="{{ route('apropos') }}" class="{{ Route::is('apropos') ? 'active' : '' }}">A PROPOS</a></li>
                        <li><a href="{{ route('products') }}" class="{{ Route::is('products') ? 'active' : '' }}">PRODUITS</a></li>
                        <li><a href="{{ route('contact') }}" class="{{ Route::is('contact') ? 'active' : '' }}">CONTACT</a></li>
                    </ul>
                </div>
                <div class="fas fa-bars" id="menu-btn"></div>
            </div>
        </div>
    </header>

    @yield('contenu')
    
    
    <footer class="border-top">
        <section class="py-3 bg-dark">
            <div class="container last-footer-contain">
                <div class="row gy-4 p-2">
                    <div class="col-12 col-md-4 present">
                        <a href="{{ route('accueil') }}"><img src="{{ url('assets/frontend/image/logosime.png')}}" alt="le logo" width="40%"></a>
                        <p class=" mt-2 fs-6" style="color:#fff;">La peinture pour les pros</p>
                        <div class="social">
                            <a href="https://www.facebook.com/profile.php?id=61569201705104" target="_blank">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://www.instagram.com/simepeinture/" target="_blank">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="https://www.tiktok.com/@sime.peinture.ci" target="_blank">
                                <i class="fab fa-tiktok"></i>
                            </a>
                        </div>
                    </div>
                    <div class="col-12 col-md-4 d-flex flex-column link">
                        <h4 class="fw-bold fs-4 mb-4">Liens</h4>
                        <a href="{{ route('accueil') }}" class="fs-6 mb-3">Accueil</a>
                        <a href="{{ route('apropos') }}" class="fs-6 mb-3">A Propos</a>
                        <a href="{{ route('products') }}" class="fs-6 mb-3">Produits</a>
                        <a href="{{ route('contact') }}" class="fs-6 mb-3">Contact</a>
                    </div>
                    <div class="col-12 col-md-4 d-flex flex-column contacts">
                        <h4 class="fw-bold fs-4 mb-4">Contacts</h4>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-phone-alt"></i>
                            <p class=" ms-2 mb-0 fs-6">(+225) 07 09 09 10 22 / 07 08 57 00 88</p>
                        </div>  
                        <div class="d-flex align-items-center mt-3">
                            <i class="fas fa-envelope"></i>
                            <p class=" ms-2 mb-0 fs-6">simepeintureci@gmail.com</p>
                        </div>
                        <div class="d-flex align-items-center mt-3">
                            <i class="fas fa-map-marker-alt"></i>
                            <p class=" ms-2 mb-0 fs-6">Riviera Palmeraie, rosiers programme 1, Barrière 3</p>
                        </div>
                    </div>
                    
                </div>
            </div>
        </section>
        <section class=" foot">
            <div class="container">
                <p class="fs-7" style="color: #fff; text-align: center;">&copy;2025 conçu par <a href="https://www.attouco.com/" target="_blank" style="text-decoration: none; color: white;">FIRME ATTOU&CO</a></p>
            </div>
        </section>
            
    </footer>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ url('assets/frontend/js/index.js') }}"></script>
    {{-- <script src="{{ url('assets/frontend/js/description.js') }}"></script> --}}
    <script src="{{ url('assets/frontend/js/text.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init();
    </script>
</body>
</html>
