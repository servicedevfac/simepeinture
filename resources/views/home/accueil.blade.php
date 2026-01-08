@extends('layouts.app')

@section('title', 'Accueil')

@section('meta-description', 'Bienvenue sur notre site de vente et fabrication de peintures sur mesure. Découvrez nos produits de qualité pour tous vos projets de décoration et rénovation, avec conseils personnalisés et livraison rapide.')

@section('meta-keywords', 'Vente de peinture en ligne, Fabrication de peinture sur mesure, Peintures écologiques et professionnelles,Peinture pour tous types de surfaces, Peinture décorative et industrielle, Peinture de qualité, Solutions peinture personnalisées')

@section('contenu')

    <main>
        <section>
            <div class="contain3">
                <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    </div>
                    <div class="carousel-inner">
                    <div class="carousel-item active">
                        <!-- <div class="overlay"></div> -->
                        <img src="{{ url('assets/frontend/image/peinture.jpg')}}" class="d-block w-100" alt="présentation">
                        <div class="carousel-caption">
                            <h5 class="Accueiltitre" >Transformez vos espaces <br> avec nos peintures de qualité</h5>
                            <a href="{{ route('contact') }}">Trouvez votre couleur parfaite</a>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <!-- <div class="overlay"></div> -->
                        <img src="{{ url('assets/frontend/image/peinture4.jpg')}}" class="d-block w-100" alt="...">
                        <div class="carousel-caption">
                            <h5 class="Accueiltitre" >Des couleurs qui inspirent, <br> des peintures qui durent  </h5>
                            <a href="{{ route('contact') }}">Trouvez votre couleur parfaite</a>
                        </div>
        
                    </div>
                    <div class="carousel-item">
                        <!-- <div class="overlay"></div> -->
                        <img src="{{ url('assets/frontend/image/peinture6.jpg')}}" class="d-block w-100" alt="...">
                        <div class="carousel-caption ">
                        <h5 class="Accueiltitre" >Libérez votre créativité avec <br> nos peintures de qualité !</h5>
                        <a href="{{ route('contact') }}">Trouvez votre couleur parfaite</a>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="background py-4">
            <div class="wrap">
                <div class="contain4 py-4">
                    <div class="row py-4">
                        <div class="col-md-7 me-4">
                        <h2 data-aos="fade-down" data-aos-duration="2000">découvrez nos services </h2>
                        <p data-aos="fade-up" data-aos-duration="2000" >
                            Que vous soyez un passionné de décoration ou un professionnel exigeant, notre entreprise vous propose une gamme complète de services de peinture adaptés à toutes vos envies. Nous nous engageons à offrir des produits de qualité supérieure pour sublimer vos espaces. <br><br>
                            <b>Fabrication de peintures personnalisées</b><br>
                            Nous mettons notre savoir-faire à votre service en fabriquant des peintures sur mesure qui répondent à vos besoins spécifiques. Que vous ayez besoin d'une teinte unique ou d'une finition particulière, nous créons des produits qui garantissent une application facile, une durabilité incomparable et des couleurs éclatantes. <br><br>
    
                            <b>Vente de peintures de qualité professionnelle</b><br>
                            Notre boutique en ligne propose une sélection de peintures pour toutes les surfaces : murs, plafonds, bois, métal, et bien plus encore. Choisissez parmi des produits écologiques, sans odeur et respectueux de l’environnement, pour des résultats à la fois durables et esthétiques. <br>
    
                            Que ce soit pour une simple retouche ou un grand projet, faites confiance à nos services de fabrication et de vente de peinture pour donner vie à vos idées !
                        </p>
                        </div>
                        <div class="col-md-2 me-4 service_1" data-aos="fade-down" data-aos-duration="1000">
                            <div class="cercle d-inline-flex justify-content-center align-items-center text-white rounded-circle" style="width:80px; height:80px; background-color:#FF7C09">
                                <i class="fa fa-tags"></i>
                            </div>
                        <h3>vente</h3>
                        </div>
                        <div class="col-md-2 service_2" data-aos="fade-up" data-aos-duration="1000" >
                            <div class="cercle d-inline-flex justify-content-center align-items-center text-white rounded-circle" style="width:80px; height:80px; background-color:#FF7C09">
                                <i class="fa fa-tools"></i>
                            </div>
                        <h3>fabrication</h3>
                        </div>
                    </div> 
                </div>
            </div>
        </section>
        
        <section class="fond py-4">
            <div class="wrap">
                <div class="product">
                    <h1 data-aos="fade-left" data-aos-duration="2000">Nos produits</h1>
                </div>
                <div class="contenu">
                    <div class="contain4">
                        @foreach ($recentsProducts as $recentsProduct )
                            <div class="cadres1" data-aos="fade-up" data-aos-duration="1500" onmouseover="this.style.backgroundColor='{{ $recentsProduct->colorproduit }}'"
                                onmouseout="this.style.backgroundColor='#f5f5f5'">
                                <div class="prices">
                                    <img src="{{ asset('/' .$recentsProduct->imgproduit)}}" alt="">
                                </div>
                                <h4>{{ $recentsProduct->nomproduit }}</h4>
                                <a href="{{ route('products') }}">En savoir plus</a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section class="fond3 py-4">
            <div class="wrap">
                <div class="contain23">
                    <div class="realisation">
                        <div class="textes">
                            <h2 data-aos="fade-right" data-aos-duration="2000">nos réalisations</h2>
                            <p class="para" data-aos="fade-up" data-aos-duration="2000">
                                Découvrez une sélection de nos projets réalisés avec soin et expertise. Chaque réalisation est le fruit de notre passion pour la peinture et de notre engagement à offrir un résultat impeccable. De la rénovation de murs intérieurs à la décoration extérieure, en passant par des travaux de finition spécialisés, nous mettons tout en œuvre pour transformer vos espaces avec des couleurs vibrantes et durables.
                            </p>
                            <!-- <button class="read-more d-none">Lire plus</button> -->
                        </div>
                        <div class="article">
                            <div class="images">
                                <img src="{{ url('assets/frontend/image/photo_1.jpg')}}" alt="" data-aos="fade-right" data-aos-duration="2000" class="img-fluid">
                                <img src="{{ url('assets/frontend/image/photo_2.jpg')}}" alt="" data-aos="fade-left" data-aos-duration="2000" class="img-fluid">
                            </div>
                            <div class="images">
                                <img src="{{ url('assets/frontend/image/photo_3.jpg')}}" alt="" data-aos="fade-up" data-aos-duration="2000" class="img-fluid">
                                <img src="{{ url('assets/frontend/image/photo_5.jpg')}}" alt="" data-aos="fade-up" data-aos-duration="2000" class="img-fluid">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="fond2 py-4">
            <div class="wrap">
                <div class="product">
                    <h1>Ce qui nous caractérise</h1>
                </div>
                <div class="contain23">
                    <div class="imagers">
                        <div class="imager">
                            <img src="{{ url('assets/frontend/image/paint_pot.jpg')}}" alt="1" data-aos="fade-down" data-aos-duration="2000">
                            <img src="{{ url('assets/frontend/image/peinture.jpg')}}" alt="2" class="img2" data-aos="fade-up" data-aos-duration="2000">
                        </div>
                    </div>
                    
                    <div class="expert">
                        <div class="qualities">
                            <div class="quality" data-aos="fade-right" data-aos-duration="2000">
                                <img src="{{ url('assets/frontend/image/icone_or.png')}}" alt="">
                                <h4>Efficace</h4>
                            </div>
                            <div class="quality" data-aos="fade-left" data-aos-duration="2000">
                                <img src="{{ url('assets/frontend/image/icone_or.png')}}" alt="" >
                                <h4>Créative</h4>
                            </div>
                        </div>
                        
                        <div class="qualities mt-5" data-aos="fade-up" data-aos-duration="2000">
                            <div class="quality" >
                                <img src="{{ url('assets/frontend/image/icone_or.png')}}" alt="" >
                                <h4>Innovante</h4>
                            </div>
                            <div class="quality" data-aos="fade-up" data-aos-duration="2000">
                                <img src="{{ url('assets/frontend/image/icone_or.png')}}" alt="" >
                                <h4>Experte</h4>
                            </div>
                        </div>
                        
                    </div> 
                </div>
            </div>
        </section>

        <section>
          
            <div class="contain3">
                <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner locations">
                    <div class="carousel-item active">
                        <div class="overlayLocation"></div>
                        <img src="{{ url('assets/frontend/image/peinture_2.png') }}" class="d-block w-100" alt="présentation">
                        <div class="carousel-caption ">
                            <div class="contacts">
                                <h4>CONTACTEZ - NOUS</h4>
                                <h3>Faites le premier pas vers une nouvelle déco</h3>
                                <p>Nos experts sont prêts à vous guider pour créer l’ambiance parfaite, contactez-nous dès aujourd'hui !</p>
                                <a href="{{ route('contact') }}">Contactez-nous</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
           
        </section>
    
    </main>

@endsection


        

        