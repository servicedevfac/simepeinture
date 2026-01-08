@extends('layouts.app')

{{-- @section('title', 'Produits') --}}

@section("title")
    Produit {{ $produits->nomproduit }} 
@endsection

@section("nomproduit")
    {{ $produits->nomproduit }} 
@endsection

@section("imgproduit")
   <img src="{{ $produits->imgproduit }}" alt="imgproduct">
@endsection

@section("description")
    {{ $produits->destination }} 
@endsection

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
                            <img src="{{ asset('/' .$produits->imgproduit)}}" alt="">
                        </div>
                        <div class="productName">
                            <h5 style="color: #FF7C09;">{{ $produits->nomproduit }}</h5>
                            <h5>{{ number_format($produits->prixproduit, 0, ',', ' ') }} FCFA</h5>
                        </div>
                       
                    </div>
                   
                    <div class="applications">
                        <div class="application">
                            <h4>Caractéristiques d'application</h4>
                            <p><b>Materiel d'application : </b> {{ $produits->materielapplication }}
                            </p>
                            <p><b>Dilution : </b> {{ $produits->dilution }}</p>
                            <p><b>Nettoyage du matériel : </b> {{ $produits->nettoyagemateriel }}
                            </p>
                        </div>
                        <div class="application">
                            <h4>Information complémentaire</h4>
                            <p><b>Hygiène et sécurité:</b> {{ $produits->hygienesecurite }}</p>
                            <p><b>Conditionnement: </b> {{ $produits->conditionnement }} Kg </p>
                            <p><b>Durée de conservation : </b>{{ $produits->dureeconservation }}</p>
                        </div>
                        <div class="pricePro">
                            <a href="https://wa.me/2250702000044?text=Bonjour%2C%20je%20souhaite%20commander%20votre%20produit." target="_blank">Commander</a>
                        </div>
                    </div>
                    
                </div>
                <div class="containerPro mt-5">
                    {{-- <div class="menus">
                        <button class="active" onclick="showContent('destination', this)">Destination</button>
                        <button onclick="showContent('particularite', this)">Particularité</button>
                        <button onclick="showContent('caracteristiquetechnique', this)">Caractéristiques techniques</button>
                        <button onclick="showContent('neufanciens', this)">Mise en œuvre</button>
                    </div> --}}
                    
                    <div class="menus">
                      <button class="active" onclick="showContent(0, this)">Destination</button>
                      <button onclick="showContent(1, this)">Particularité</button>
                      <button onclick="showContent(2, this)">Caractéristiques techniques</button>
                      <button onclick="showContent(3, this)">Mise en oeuvre</button>
                    </div>
                    <div id="allContents" style="display: none;">
                        <div id="content-0">
                            {!! $produits->destination !!}
                        </div>
                        <div id="content-1" style = "width: 100%;">
                            {!! $produits->particularite !!}
                        </div>
                        <div id="content-2">{!! $produits->caracteristiquetechnique !!}</div>
                        <div id="content-3">
                            <div style="width: 100%">
                                <table style="width: 100%; border-collapse: collapse; margin-bottom: 40px;">
                                    <tr>
                                        <th style="border: 1px solid #aaa; padding: 8px; text-align: left;">Support<br>(Intérieur & Extérieur)</th>
                                        <td style="border: 1px solid #aaa; padding: 8px; text-align: left;">{!! $produits->support !!}</td>
                                    </tr>
                                    <tr>
                                        <th style="border: 1px solid #aaa; padding: 8px; text-align: left;">Impression</th>
                                        <td style="border: 1px solid #aaa; padding: 8px; text-align: left;">{!! $produits->impression !!}</td>
                                    </tr>
                                    <tr>
                                        <th style="border: 1px solid #aaa; padding: 8px; text-align: left;">Finition</th>
                                        <td style="border: 1px solid #aaa; padding: 8px; text-align: left;">{!! $produits->finition !!}</td>
                                    </tr>
                                </table>
                    
                                <p style="margin-top: 15px;">
                                    {!! $produits->neufanciens !!}
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="content" id="dynamicText">
                        <div id="destination">{!! $produits->destination !!}</div>                           
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<script>
    function showContent(index, button) {
        // Récupérer le contenu HTML déjà injecté dans le DOM
        const content = document.getElementById('content-' + index).innerHTML;

        // Mettre à jour dynamiquement la section visible
        document.getElementById("dynamicText").innerHTML = content;

        // Gérer les classes actives
        const buttons = document.querySelectorAll(".menus button");
        buttons.forEach(btn => btn.classList.remove("active"));
        button.classList.add("active");
    }

</script>

@endsection

