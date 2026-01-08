@extends('layouts.app')

@section('title', 'Contact')

@section('meta-description', 'Vous avez des questions ou besoin d\'assistance ? Contactez-nous dès aujourd\'hui pour des conseils personnalisés, des informations sur nos produits ou un devis. Notre équipe est là pour vous aider !')

@section('meta-keywords', 'Contact peinture en ligne, Devis peinture personnalisé, Conseils sur la peinture, Service client peinture, Assistance peinture, Demande d’informations peinture, Questions sur nos produits, Prendre contact avec nos experts peinture, Service de conseil peinture personnalisé')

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
                            <h5 class="location-title" data-aos="fade-down" data-aos-duration="1000">CONTACT</h5>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-4">
            <div class="wrap">
                <div class="contact-container">
                    <div class="contact-info">
                        <div class="d-flex align-items-center mt-5 info1">
                            <img src="{{ url('assets/frontend/image/tabler_location-filled.png') }}" alt="" style="width: 58px;">
                            <p class=" ms-2 mb-0 ">Riviera Palmeraie, en face de rosiers programme 1, Barrière 3</p>
                        </div>
                       
                        <div class="d-flex align-items-center  info1">
                           <img src="{{ url('assets/frontend/image/material-symbols_mail.png')}}" alt="" style="width: 48px;">
                            <p class=" ms-2 mb-0 ">simepeintureci@gmail.com</p>
                        </div>
                       
                        <div class="d-flex align-items-center">
                            <img src="{{ url('assets/frontend/image/fluent-emoji-high-contrast_telephone.png')}}" alt="" style="width: 48px; ">
                            <p class=" ms-2 mb-0 ">(+225) 07 09 09 10 22 <br> (+225) 07 08 57 00 88</p>
                        </div>  
                    </div>
                    <div class="contact-form">
                        <h2 style="text-align: center; margin-bottom: 55px;">FORMULAIRE DE CONTACT</h2>
                        <form method="POST" action="{{ route('contact.store') }}">
                            @csrf
                            <div class="form-group">
                                <div>
                                    <input type="text" placeholder="Nom" name="nom" id="nom" value="{{ old('nom') }}">
                                </div>
                                <div>
                                    <input type="text" placeholder="Prenom" name="prenom" id="prenom" value="{{ old('prenom') }}">
                                </div>
                                
                            </div>
                            <div class="form-group">
                                <div>
                                    <input type="email" placeholder="email" name="mail" id="mail" value="{{ old('mail') }}" >
                                </div>
                                <div>
                                    <input type="tel" placeholder="Téléphone: +2250101010101" name="contact" id="contact" value="{{ old('contact') }}">
                                </div>
                         
                            </div>
    
                            <input type="text" placeholder="Objet" name="objet" id="objet" value="{{ old('objet') }}">
    
                            <textarea name="message" id="message" placeholder="Message"></textarea>
                            <button type="submit">ENVOYER</button>
                        </form>
                    </div>
                </div>
            </div>
            
        </section>
        
        <section class="py-4">
            <div class="contain25">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3972.338622054884!2d-3.9722706268907895!3d5.365209935542625!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xfc1edb6f1a1e7cb%3A0x81168f1717ba8d83!2sSIME%20PEINTURE%20CIV!5e0!3m2!1sen!2sci!4v1738683355517!5m2!1sen!2sci" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </section>
    
    </main>

@endsection

