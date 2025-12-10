@extends('layouts.app')

@section('title', 'Services')

@section('content')
<main>
    <section class="banniereservice">
        <div class="overlayss"></div>
        <div class="banniere-contentabout" data-aos="fade-down" data-aos-duration="1000" data-aos-once="true" >
            <h1>Decouvrez nos <br> services</h1>
        </div>
    </section>

    <section class="py-5">
        <div class="wrap">
            <div class="offre-enterprise">
                <div class="locat pe-5" data-aos="fade-right" data-aos-duration="1000" data-aos-once="true" >
                    <div class="titles1">
                        <div class="barre"></div>
                        <span class="texte">vente</span>
                    </div>
                    <p class="mt-3 mb-4">
                        Vous cherchez un terrain ou une maison en Côte d’Ivoire ?
                        Nous vous proposons des biens 100% sécurisés, avec des titres 
                        fonciers clairs et un accompagnement juridique pour garantir un 
                        investissement sans litige.<br><br>
                        Des terrains avec ACD (Arrêté de Concession Défi nitive)Des maisons 
                        prêtes à habiter Un accompagnement administratif complet
                         
                    </p>
                    <a href="{{ route('offres') }}#achat">acheter</a>
    
                </div>
                <div class="loc" data-aos="fade-left" data-aos-duration="1000" data-aos-once="true">
                    <div class="loc-img">
                        <img src="{{ url('assets/front/image/angorankoi.jpg') }}" alt="">
                    </div>
                </div>
            </div>
        </div>
        
    </section>

    <section class="py-5">
        <div class="wrap">
            <div class="offre-enterprise">

                <div class="locs" data-aos="fade-right" data-aos-duration="1000" data-aos-once="true">
                    <div class="locs-img">
                        <img src="{{ url('assets/front/image/Villa.png')}}" alt="">
                    </div>
                </div>
    
                <div class="locats ps-5" data-aos="fade-left" data-aos-duration="1000" data-aos-once="true">
                    <div class="titles1">
                        <div class="barre"></div>
                        <span class="texte">Location</span>
                    </div>
                    <p class="mt-3 mb-4">
                        Trouvons ensemble votre prochain logement ou local commercial !<br><br>
                        Vous recherchez une maison, un appartement ou des bureaux à louer ?
                         Fac de l’Immobilier vous aide à trouver le bien qui correspond à 
                         vos besoins en toute simplicité.
                    </p>
                    <a href="{{ route('offres') }}#location">louer</a>
    
                </div>
                
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="wrap">
            <div class="title">
                <div class="barre"></div>
                <span class="texte">gestion locative</span>
            </div>
            <div class="offre-enterprise">
                <div class="locat pe-5" data-aos="fade-right" data-aos-duration="1000" data-aos-once="true">
                    
                    <p class="mt-3 mb-4">
                        Propriétaire d’un bien ? Maximisez vos revenus sans stress grâce
                        à notre service de gestion locative. Nous nous chargeons de trouver 
                        des locataires fi ables, gérer les loyers et assurer l’entretien de votre bien. <br><br>
                        Sélection rigoureuse des locataires, Suivi des paiements et gestion des loyers, Maintenance et réparations pour préserver votre investissement
                    </p>
    
                    <h5 style="font-family: 'Bebas Neue', serif; color: #cc0000;">Pourquoi nous confier votre gestion locative</h5>
                    <div class="values1">
                        <div class="val1">
                            <i class="fas fa-file-contract "></i>
                            <p>Professionnalisme</p>
                        </div>
                        <div class="val1">
                            <i class="fas fa-check-circle "></i>
                            <p class="">Expertise</p>
                        </div>
                        <div class="val1">
                            <i class="fas fa-project-diagram "></i>
                            <p>Organisation</p>
                        </div>
                        
                    </div>
    
                    <a href="{{ route('contact') }}">Contactez - Nous</a>
    
                </div>
                <div class="loc1" data-aos="fade-left" data-aos-duration="1000" data-aos-once="true">
                    <div class="locs1-img">
                        <img src="{{ url('assets/front/image/home1.jpg') }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>
   
    <section class="py-5">
        <div class="wrap">
            <div class="btp ps-5" style="padding: 50px 80px;" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
                <div class="titles1">
                    <div class="barre"></div>
                    <span class="texte">Construction</span>
                </div>
                <p class="mt-3 mb-4">
                    Bâtissons ensemble la maison de vos rêves. 
                    La Fac de l’Immobilier vous accompagne dans la construction de votre maison en Côte d’Ivoire. 
                    <b>Plans personnalisés et suivi des travaux</b>, <b>Utilisation de matériaux de qualité</b> et <b>Respect des délais et du budget.</b> 
                </p>
            </div>
            
            
            <div class="offre-enterprise">
                <div class="loc" data-aos="fade-right" data-aos-duration="1000" data-aos-once="true">
                    <div class="locs-img">
                        <img src="{{ url('assets/front/image/location.jpg')}}" alt="">
                    </div>
                </div>
                <div class="locat mt-4 ps-5" data-aos="fade-left" data-aos-duration="1000" data-aos-once="true">
                    <h5 style="font-family: 'Bebas Neue', serif; color: #cc0000;">A partir de 55 Millions</h5>
                    <h5 style="font-family: 'Bebas Neue', serif; color: #cc0000;">TYPE F6 300 m²</h5>
                    <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Sapiente accusantium possimus 
                        voluptates, debitis omnis dolore deleniti! Eos, qui, sit deserunt debitis autem, corrupti 
                        placeat esse eligendi asperiores dolor mollitia molestias.
                    </p>
                    <h5 style="font-family: 'Bebas Neue', serif; color: #cc0000;">surperficie</h5>
                    <h6 style="font-family: 'Bebas Neue', serif; margin-bottom: 15px;">> 400 M * (20 X 20)</h6>
                    <h5 style="font-family: 'Bebas Neue', serif; color: #cc0000;">Nombre de pieces</h5>
                    <h6 style="font-family: 'Bebas Neue', serif; margin-bottom: 35px;">04 chambres et 01 salon</h6>
                    
                    <a href="{{ route('contact') }}">Contactez - Nous</a>
    
                </div>
                
            </div>
    
            <div class="offre-enterprise" style="margin-top: 65px;">
               
                <div class="locat mt-4 pe-5" data-aos="fade-right" data-aos-duration="1000" data-aos-once="true">
                    <h5 style="font-family: 'Bebas Neue', serif; color: #cc0000;">A partir de 55 Millions</h5>
                    <h5 style="font-family: 'Bebas Neue', serif; color: #cc0000;">TYPE F6 300 m²</h5>
                    <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Sapiente accusantium possimus 
                        voluptates, debitis omnis dolore deleniti! Eos, qui, sit deserunt debitis autem, corrupti 
                        placeat esse eligendi asperiores dolor mollitia molestias.
                    </p>
                    <h5 style="font-family: 'Bebas Neue', serif; color: #cc0000;">surperficie</h5>
                    <h6 style="font-family: 'Bebas Neue', serif; margin-bottom: 15px;">> 400 M * (20 X 20)</h6>
                    <h5 style="font-family: 'Bebas Neue', serif; color: #cc0000;">Nombre de pieces</h5>
                    <h6 style="font-family: 'Bebas Neue', serif; margin-bottom: 35px;">04 chambres et 01 salon</h6>
                    
                    <a href="{{ route('contact') }}">Contactez - Nous</a>
    
                </div>
                <div class="loc" data-aos="fade-left" data-aos-duration="1000" data-aos-once="true">
                    <div class="locs-img">
                        <img src="{{ url('assets/front/image/Home3.jpg')}}" alt="">
                    </div>
                </div>
                
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="wrap">
            <div class="title">
                <div class="barre"></div>
                <span class="texte">RENOVATION , rehabilitation</span>
            </div>
            <div class="offre-enterprise">
                <div class="locat pe-5" data-aos="fade-right" data-aos-duration="1000" data-aos-once="true">
                    
                    <p class="mt-3 mb-4">
                        Votre maison ou votre immeuble a besoin d’un coup de neuf ? Nous redonnons vie à vos espaces grâce à nos travaux de rénovation et de réhabilitation. <br><br>
                        <b>Modernisation des installations</b>, <b>Amélioration de l’isolation et de la sécurité</b> et <b>Rénovation complète ou partielle selon vos besoins.</b>  
                    </p>
    
                    <h5 style="font-family: 'Bebas Neue', serif; color: #cc0000;">Pourquoi nous FAIRE CONFIANCE</h5>
                    <div class="values1">
                        <div class="val1">
                            <i class="fas fa-file-contract "></i>
                            <p>Professionnalisme</p>
                        </div>
                        <div class="val1">
                            <i class="fas fa-check-circle "></i>
                            <p class="">Expertise</p>
                        </div>
                        <div class="val1">
                            <i class="fas fa-project-diagram "></i>
                            <p>Organisation</p>
                        </div>
                        
                    </div>
    
                    <a href="{{ route('contact') }}">Contactez - Nous</a>
    
                </div>
                <div class="loc1" data-aos="fade-left" data-aos-duration="1000" data-aos-once="true">
                    <div class="locs1-img">
                        <img src="{{ url('assets/front/image/renov.jpg')}}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="py-5"> 
        <div class="wrap">
            <div class="offre-enterprise">
                <div class="loc1" data-aos="fade-right" data-aos-duration="1000" data-aos-once="true">
                    <div class="locs1-img">
                        <img src="{{ url('assets/front/image/amenagement.jpg')}}" alt="">
                    </div>
                </div>
                <div class="locat ps-5" data-aos="fade-left" data-aos-duration="1000" data-aos-once="true">
                    <div class="titles1">
                        <div class="barre"></div>
                        <span class="texte">amENAGEMENT FONCIER</span>
                    </div>
                    <p class="mt-3 mb-4">
                        Un terrain bien aménagé prend de la valeur et devient plus attractif pour les acheteurs et investisseurs. 
                        Nous transformons vos parcelles en terrains prêts à bâtir ou être revendus. <br><br>
                        <b>Bornage et viabilisation (eau, électricité, routes)</b>, <b>Création de lotissements et infrastructures</b>
                        et <b>Valorisation pour optimiser la rentabilité</b>
                    </p>
    
                    <h5 style="font-family: 'Bebas Neue', serif; color: #cc0000;">Pourquoi nous FAIRE CONFIANCE</h5>
                    <div class="values1">
                        <div class="val1">
                            <i class="fas fa-file-contract "></i>
                            <p>Professionnalisme</p>
                        </div>
                        <div class="val1">
                            <i class="fas fa-check-circle "></i>
                            <p class="">Expertise</p>
                        </div>
                        <div class="val1">
                            <i class="fas fa-project-diagram "></i>
                            <p>Organisation</p>
                        </div>
                        
                    </div>
    
                    <a href="{{ route('contact') }}">Contactez - Nous</a>
    
                </div>
                
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="wrap">
            <div class="title">
                <div class="barre"></div>
                <span class="texte">BATIMENT TRAVAUX PUBLIC</span>
            </div>
            <div class="offre-enterprise">
                <div class="locat pe-5" data-aos="fade-right" data-aos-duration="1000" data-aos-once="true">
                    <p class="mt-3 mb-4">
                        Besoin de construire des infrastructures solides et durables ? Notre expertise en BTP couvre tous les types de travaux publics et privés. <br><br>
                        <b>Construction de routes et voiries</b>, <b>Réalisation de bâtiments industriels et commerciaux</b>
                        et <b>Grands travaux de génie civil et aménagements urbains</b>
                    </p>
    
                    <h5 style="font-family: 'Bebas Neue', serif; color: #cc0000;">Pourquoi nous FAIRE CONFIANCE</h5>
                    <div class="values1">
                        <div class="val1">
                            <i class="fas fa-file-contract "></i>
                            <p>Professionnalisme</p>
                        </div>
                        <div class="val1">
                            <i class="fas fa-check-circle "></i>
                            <p class="">Expertise</p>
                        </div>
                        <div class="val1">
                            <i class="fas fa-project-diagram "></i>
                            <p>Organisation</p>
                        </div>
                        
                    </div>
    
                    <a href="{{ route('contact') }}">Contactez - Nous</a>
    
                </div>
                <div class="loc1" data-aos="fade-left" data-aos-duration="1000" data-aos-once="true">
                    <div class="locs1-img">
                        <img src="{{ url('assets/front/image/BTP.jpg')}}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection