@extends('layouts.app')

@section('title', 'Produits')

@section('meta-description', 'Explorez notre large gamme de peintures pour tous types de surfaces : murs, bois, métal, carrelage et plus. Peintures écologiques, décoratives, professionnelles et personnalisées adaptées à vos besoins.')

@section('meta-keywords', 'Peinture pour murs, bois, métal, Peinture anti-humidité, Peinture résistante aux intempéries, Peinture pour intérieur et extérieur, Peinture décorative, Peinture acrylique, glycéro, Teintes personnalisées, Peinture professionnelle, Peinture de protection et rénovation, Peinture écologique et durable')

@section('contenu')
<main>
    <section>
        <div class="contain3">
            <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner location">
                <div class="carousel-item active">
                    <div class="overlayLocation"></div>
                    <img src="{{ url('assets/frontend/image/Baniere.png')}}" class="d-block w-100" alt="présentation">
                    <div class="carousel-caption">
                        <h5 class="location-title" data-aos="fade-down" data-aos-duration="1000">PRODUITS</h5>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="fond py-4">
        <div class="wrap">
            <div class="product" data-aos="fade-left" data-aos-duration="1000">
                <h1>Nos produits</h1>
            </div>
            <div class="contenu">
                <div class="contain4">
                    @foreach ($produits as $produit)

                    


                    <div class="cadres1" data-aos="fade-up" data-aos-duration="1500" onmouseover="this.style.backgroundColor='{{ $produit->colorproduit }}'"
                        onmouseout="this.style.backgroundColor='#f5f5f5'">
                        <div class="prices">
                            <img src="{{ asset('/' .$produit->imgproduit)}}" alt="">
                        </div>
                        <h4>{{ $produit->nomproduit }}</h4>
                        <p class="text-limit" >{!! Str::limit(strip_tags($produit->destination), 239) !!}</p>
                        <h4 style="text-align: center; font-size:18px; font-weight: 600;">{{ number_format($produit->prixproduit, 0, ',', ' ') }} FCFA</h4>
                        <a href="{{ route('produitshow', $produit->slug) }}">En savoir plus</a>
                    </div>


                    @endforeach
                    

                    {{-- <div class="cadres1" data-aos="fade-up" data-aos-duration="1500">
                        <div class="prices">
                            <img src="{{ url('assets/frontend/image/produits/Daishi.png')}}" alt="">
                        </div>
                        <h4>Daishi</h4>
                        <p class="text-limit" >Peinture acrylique destinée aux travaux courants en intérieur, 
                            neufs ou anciens, en application directe ou après une couche d'impression et d'enduit au besoin.
                        </p>
                        <h4 style="text-align: center; font-size:18px; font-weight: 600;">17 000 FCFA</h4>
                        <a href="{{ route('description') }}">En savoir plus</a>
                    </div>
                    <div class="cadres2" data-aos="fade-up" data-aos-duration="1000">
                        <div class="prices">
                            <img src="{{ url('assets/frontend/image/produits/Lelass.png')}}" alt="">
                        </div>
                        <h4>le lass</h4>
                        <p class="text-limit">Peinture mate à base de copolymères acryliques en dispersion aqueuse destinée aux travaux en intérieur et
                            extérieur neufs ou anciens, en application directe ou après une couche d'impression.</p>
                            <h4 style="text-align: center; font-size:18px; font-weight: 600;">22 000 FCFA</h4>
                        <a href="#">En savoir plus</a>
                    </div>
                    <div class="cadres3" data-aos="fade-up" data-aos-duration="1500">
                        <div class="prices">
                            <img src="{{ url('assets/frontend/image/produits/SIME COLORS.png')}}" alt="">
                        </div>
                        <h4>sime color</h4>
                        <p class="text-limit">Peinture mate à base de copolymères acryliques en dispersion aqueuse destinée aux travaux en intérieur et 
                            extérieur neuf ou anciens, en application directe ou après une couche d'impression.
                        </p>
                        <h4 style="text-align: center; font-size:18px; font-weight: 600;">30 000 FCFA</h4>
                        <a href="{{ route('description') }}">En savoir plus</a>
                    </div> 
                    <div class="cadres4" data-aos="fade-up" data-aos-duration="1500">
                        <div class="prices">
                            <img src="{{ url('assets/frontend/image/produits/SIMEX2000.png')}}" alt="vernis a eau">
                        </div>
                        <h4>simex 2000</h4>  
                        <p class="text-limit">Peinture Acrylique destinée aux travaux de finition haut de gamme en INT/EXT neufs ou anciens,
                            en application directe ou après une couche d'impression.
                        </p> 
                        <h4 style="text-align: center; font-size:18px; font-weight: 600;">100 000 FCFA</h4>
                        <a href="#">En savoir plus</a>
                    </div>
                    <div class="cadres5" data-aos="fade-up" data-aos-duration="1500">
                        <div class="prices">
                            <img src="{{ url('assets/frontend/image/produits/SIMEX 3000.png')}}" alt="vernis a eau">
                        </div>
                        <h4>simex 3000</h4>  
                        <p class="text-limit">Peinture Acrylique destinée aux travaux de finition haut de gamme en INT/EXT neufs ou anciens,
                            en application directe ou après une couche d'impression.
                        </p> 
                        <h4 style="text-align: center; font-size:18px; font-weight: 600;">120 000 FCFA</h4>
                        <a href="#">En savoir plus</a>  
                    </div>
                    <div class="cadres6" data-aos="fade-up" data-aos-duration="1000">
                        <div class="prices">
                            <img src="{{ url('assets/frontend/image/produits/SIMEGRES.png')}}" alt="">
                        </div>
                        <h4>simegrès</h4>  
                        <p class="text-limit">Le simegrès est un revêtement de peinture épais 
                            int-ext avec un aspect grésé-ribbé aux copolymères acryliques en dispersion
                            aqueuse. il est présenté sous forme de pâte onctueuse principalement utilisé pour les facades de vos bâtiments et 
                            pour la décoration intérieur 
                        </p> 
                        <h4 style="text-align: center; font-size:18px; font-weight: 600;">20 000 FCFA</h4>
                        <a href="{{ route('description') }}">En savoir plus</a> 
                    </div> --}}
                    {{-- <div class="cadres7" data-aos="fade-up" data-aos-duration="1000">
                        <div class="prices">
                            <img src="{{ url('assets/frontend/image/produits/diluant a.jpg')}}" alt="">
                        </div>
                        <h4>simegrès</h4>  
                        <p>Peinture Acrylique destinée aux travaux de finition haut de gamme en INT/EXT neufs ou anciens,
                            en application directe ou après une couche d'impression.
                        </p> 
                        <a href="#">En savoir plus</a> 
                    </div> --}}
                    {{-- <div class="cadres8" data-aos="fade-up" data-aos-duration="1000">
                        <div class="prices">
                            <img src="{{ url('assets/frontend/image/produits/diluant.jpg')}}" alt="">
                        </div>
                        <h4>DILUANT</h4>   
                    </div>
                    <div class="cadres9" data-aos="fade-up" data-aos-duration="1000">
                        <div class="prices">
                            <img src="{{ url('assets/frontend/image/produits/dashi.jpg')}}" alt="">
                        </div>
                        <h4>PEINTURE DAISHI</h4>   
                    </div>
                    <div class="cadres10" data-aos="fade-up" data-aos-duration="1000">
                        <div class="prices">
                            <img src="{{ url('assets/frontend/image/produits/le lass.jpg')}}" alt="">
                        </div>
                        <h4>PEINTURE LASS</h4>   
                    </div> --}}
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
                        <div class="carousel-caption">
                            <div class="wrap">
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
            </div>
        </div>
    </section>
   
</main>
@endsection