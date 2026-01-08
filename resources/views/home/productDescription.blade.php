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
    <section class="py-4">
        <div class="wrap">
            <div class="descriptionContain">
                <div class="productCarac mb-4">
                    <div class="imgPrix">
                        <div class="productImg">
                            <img src="{{ url('assets/frontend/image/produits/SIMEGRES.png')}}" alt="">
                        </div>
                        <div class="productName">
                            <h5 style="color: #FF7C09;">SIMEGRES</h5>
                            <h5>20 000 FCFA</h5>
                        </div>
                       
                    </div>
                   
                    <div class="applications">
                        <div class="application">
                            <h4>Caractéristiques d'application</h4>
                            <p><b>Materiel d'application : </b> lisseuse inox, 
                                lisseuse plastique et matériel de projection basse pression
                            </p>
                            <p><b>Dilution : </b> Prêt à l'emploi</p>
                            <p><b>Nettoyage du matériel : </b> A l'eau ou au solvant si le produit a séché.
                            </p>
                        </div>
                        <div class="application">
                            <h4>Information complémentaire</h4>
                            <p><b>Hygiène et sécurité:</b>Produit en phase acqueuse, soumis à l'étiquetage.</p>
                            <p><b>Conditionnement: </b> 30 Kg </p>
                            <p><b>Durée de conservation : </b>24 mois dans son emballage d'origine non entamé</p>
                        </div>
                        <div class="pricePro">
                            <a href="#">Commander</a>
                        </div>
                    </div>
                    
                </div>
                <div class="containerPro mt-5">
                    <div class="menus">
                      <button class="active" onclick="showContent(0, this)">Destination</button>
                      <button onclick="showContent(1, this)">Particularité</button>
                      <button onclick="showContent(2, this)">Caractéristiques techniques</button>
                      <button onclick="showContent(3, this)">Mise en oeuvre</button>
                    </div>
                    <div class="content" id="dynamicText">
                        Le simegrès est un revêtement de peinture épais 
                        int-ext avec un aspect grésé-ribbé aux copolymères acryliques en dispersion
                        aqueuse. il est présenté sous forme de pâte onctueuse principalement utilisé pour les facades de vos bâtiments et 
                        pour la décoration intérieur 
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    {{-- <section>
        <div class="contain3">
            <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner locations">
                <div class="carousel-item active">
                    <div class="overlayLocation"></div>
                    <img src="{{ url('assets/frontend/image/peinture_2.png') }}" class="d-block w-100" alt="présentation">
                    <div class="carousel-caption">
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
    </section> --}}
   
</main>
@endsection