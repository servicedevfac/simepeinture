@extends('layouts.app')

@section('title', 'A Propos')

@section('meta-description', 'Apprenez-en plus sur notre entreprise spécialisée dans la fabrication et la vente de peintures de qualité. Notre expertise, nos valeurs et notre engagement à offrir des solutions durables pour vos projets.')

@section('meta-keywords', 'Fabrication de peinture de qualité, Expertise en peinture, Peinture sur mesure, Peinture écologique, Marque de peinture responsable, Fabricant de peinture durable, Histoire et valeurs de l’entreprise, Engagement environnemental peinture')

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
                            <h5 class="location-title" data-aos="fade-down" data-aos-duration="1000">A PROPOS</h5>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    
        <section class="py-4 background mt-4">
            <div class="wrap">
                <div class="contain24 mt-4">
                    <div class="learn">
                        <div class="texte" data-aos="fade-right" data-aos-duration="2000">
                            <h3>Qui sommes nous ?</h3>
                            <p class="para1">Nous sommes une entreprise passionnée par l’art de la peinture, dédiée à transformer vos espaces avec des couleurs éclatantes et des finitions parfaites. Forts de plusieurs années d'expérience, nous mettons notre savoir-faire et notre expertise au service de vos projets, qu'il s'agisse de petites rénovations ou de grandes réalisations. <br>
    
                            Notre équipe d'experts est composée de professionnels qualifiés, toujours à l'écoute de vos besoins et soucieux de vous offrir des solutions personnalisées, adaptées à vos goûts et à votre budget. Nous travaillons avec des matériaux de haute qualité, respectueux de l'environnement, pour vous garantir des résultats durables et esthétiques. <br>
    
                            Nous croyons que chaque espace mérite d’être unique et que chaque projet est une nouvelle occasion de faire briller votre créativité. Que vous soyez un particulier ou un professionnel, nous vous accompagnons à chaque étape de votre projet, du choix de la peinture à sa mise en œuvre.
                            </p>
                            <!-- <button class="read-more1 d-none">Lire plus</button> -->
                        </div>
                    </div>
                    <div class="image1" data-aos="fade-left" data-aos-duration="2000">
                        <img src="{{ url('assets/frontend/image/image-about.png')}}" alt="">
                    </div>
                </div>
            </div>
        </section>
        <section class="py-4 mt-4">
            <div class="wrap">
                <div class="contain24 mt-4">
                    <div class="image1" >
                        <div class="images2">
                            <div class="cadreImag" data-aos="fade-right" data-aos-duration="2000">
                                <img src="{{ url('assets/frontend/image/Decor1.png')}}" alt="">
                            </div>
                            <div class="cadreIma" data-aos="fade-down" data-aos-duration="2000">
                                <h3>+3 ans <br> d'Expériences</h3>
                                {{-- <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p> --}}
                            </div>
                        </div>
                        <div class="divImage" data-aos="fade-up" data-aos-duration="2000">
                            <img src="{{ url('assets/frontend/image/peinture.jpg')}}" alt="" class="img3">
                        </div>
                        
                    </div>
                    
                    
                    <div class="learn">
                        <div class="texte" data-aos="fade-left" data-aos-duration="2000">
                            <h3>Nos Valeurs </h3>
                            <p class="para1">
                                Chez <strong><span style="text-transform: uppercase;">Sime Peinture Ci</span></strong>, nous croyons que chaque projet de peinture doit être une véritable œuvre d’art. C’est pourquoi nous nous engageons à offrir un travail de qualité, en utilisant des matériaux durables et respectueux de l’environnement. <br>
    
                                Notre équipe met un point d'honneur à écouter vos besoins et à vous accompagner à chaque étape, de la conception à la réalisation. Nous privilégions <b>l'innovation</b> et <b>la créativité</b> pour vous offrir des solutions modernes et personnalisées, tout en respectant vos délais. <br>
    
                                La satisfaction de nos clients est notre priorité absolue. Nous nous assurons que chaque projet soit une réussite, en garantissant des finitions soignées et une expérience sans faille.
                            </p>
                            <!-- <button class="read-more1 d-none">Lire plus</button> -->
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="team-section py-4">
            <div class="wrap">
                <h3 class="mt-4 text-uppercase mb-4 " style="color: #FF7C09; font-weight: 700;" data-aos="fade-left" data-aos-duration="500">Découvrez notre équipe dynamique</h3>
                <div class="team-grid mt-4" data-aos="fade-up" data-aos-duration="1000">
                    <div class="team-card" style="background: linear-gradient(to top, #f39c12, #f1c40f);">
                        <img src="{{ url('assets/frontend/image/decor4.png')}}" alt="Team Member">
                        <h3>Porata Barat</h3>
                        <p>Founder</p>
                    </div>
                    <div class="team-card" style="background: linear-gradient(to top, #16a085, #1abc9c);">
                        <img src="{{ url('assets/frontend/image/decor4.png')}}" alt="Team Member">
                        <h3>Larata Makat</h3>
                        <p>Founder</p>
                    </div>
                    <div class="team-card" style="background: linear-gradient(to top, #8e44ad, #9b59b6);">
                        <img src="{{ url('assets/frontend/image/decor3.png')}}" alt="Team Member">
                        <h3>Karat Metana</h3>
                        <p>Founder</p>
                    </div>
                    <div class="team-card" style="background: linear-gradient(to top, #e74c3c, #e67e22);">
                        <img src="{{ url('assets/frontend/image/decor4.png')}}" alt="Team Member">
                        <h3>Porata Barat</h3>
                        <p>Founder</p>
                    </div>
                    
                </div>
            </div>
        </section>

    </main>

@endsection