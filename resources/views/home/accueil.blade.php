@extends("layouts.app")

@section('title', 'Accueil')

@section("content")

<main>
    <section class="banniere">
        <div class="contenu-banniere">
            <div class="banniere-content" data-aos="fade-right" data-aos-duration="1000" data-aos-once="true">
                <h1>Bienvenue à fac de  l'Immobilier</h1>
                <p>Ne prenez aucun risque avec votre argent. Investissez en toute sécurité avec Fac de l’Immobilier. Zéro arnaque, Zéro litige</p>
            </div>
            <div class="banniere-image" data-aos="fade-left" data-aos-duration="1000" data-aos-once="true">
                <img src="{{ url('assets/front/image/maison.png')}}" alt="">
            </div>
        </div>
       
    </section>
    <section class="stats" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
        <div class="stat yellow">
            <p class="number">+5</p>
            <p class="label">ANNÉES D'EXPÉRIENCE</p>
        </div>
        <div class="stat red">
            <p class="number">34</p>
            <p class="label">BIENS VENDUS</p>
        </div>
        <div class="stat black">
            <p class="number">24</p>
            <p class="label">CLIENTS SATISFAITS</p>
        </div>
    </section>
    <section class="py-5">
        <div class="wrap">
            <div class="title" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
                <div class="barre"></div>
                <span class="texte">Nos biens Immobiliers</span>
            </div>
            <div class="cadres" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
                @foreach($bienimmobiliers as $key => $bienimmobilier)
                <a href="{{ route('offres') }}" style="text-decoration: none; color: black;">
                    <div class="cadre">
                        <div class="cadImage">
                            <img src="{{ url('/uploads/ventes/', $bienimmobilier->imgvente)  }}" alt="biens en vente">
                        </div>
                        <div class="barres"></div>
                        <div class="detail">
                            <div class="nom">
                                <p>{{ $bienimmobilier->typebien }}</p>
                            </div>
                            <div class="metre">
                                <p>{{ $bienimmobilier->superficie }}</p>
                            </div>
                        </div>
                        <div class="map">
                            <div class="icone">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="maptexte">
                                <p>{{ $bienimmobilier->localisation }}</p>
                            </div>
                        </div>
                        <div class="barres"></div>
                        <div class="price">
                            <p>Prix: </p>
                            <p>{{ number_format($bienimmobilier->prixvente , 0, ',', ' ') }} Fcfa</p>
                        </div>
                    </div>
                </a>
                @endforeach
                
            </div>
        </div>
        
    </section>

    <section class=" py-5 description">
       <div class="wrap">
        <div class="contenuDescriptive">
            <div class="contenus">
                <div class="cadImages" data-aos="fade-right" data-aos-duration="1000" data-aos-once="true">
                    <img src="{{ url('assets/front/image/home1.jpg')}}" alt="">
                </div>
                <div class="cadImage" data-aos="fade-left" data-aos-duration="1000" data-aos-once="true">
                    <img src="{{ url('assets/front/image/home2.jpg')}}" alt="">
                </div>
            </div>
            <div class="textContent" data-aos="fade-left" data-aos-duration="1000" data-aos-once="true">
                <p>Le marché immobilier en Côte d’Ivoire est rempli d’opportunités… mais aussi de pièges. 
                    Arnaques, terrains litigieux, documents falsifi és, mauvaises constructions … 
                    Trop de personnes ont perdu leur argent en voulant investir.
                </p>
                <p>Chez Fac de l’Immobilier, nous avons une mission simple : sécuriser votre investissement 
                    et vous accompagner à chaque étape. Acheter un terrain, construire votre maison, gérer 
                    vos biens locatifs ou rentabiliser votre investissement ne devrait pas être un parcours
                    du combattant.
                </p>
                <p>Nous vous apportons expertise, transparence et fi abilité pour que votre projet immobilier
                     devienne une réalité, sans stress ni mauvaise surprise.
                </p>
            </div>
        </div>
        <div class="value" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
            <div class="val1">
                <img src="{{ url('assets/front/image/expertise.png')}}" alt="">
                <h1>L'expertise</h1>
            </div>
            <div class="val1">
                <img src="{{ url('assets/front/image/acces.png')}}" alt="">
                <h1>L'acces</h1>
            </div>
            <div class="val1">
                <img src="{{ url('assets/front/image/service.png')}}" alt="">
                <h1>Le service</h1>
            </div>
        </div>
       </div>
    </section>

    <section class="py-5">
        <div class="wrap">
            <div class="title" data-aos="fade-right" data-aos-duration="1000" data-aos-once="true">
                <div class="barre"></div>
                <span class="texte">ils temoignent</span>
            </div>
            <div class="testimonials" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
                <div class="testimonial">
                    <h1>vos avis comptent</h1>
                    <p>Votre avis est essentiel pour nous. Vos retours précieux nous permettent de constamment améliorer et adapter nos services pour mieux répondre à vos besoins.</p>
                </div>
                <div class="parte" >
                    <div class="swiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="testimonial-header">
                                    <!-- <img src="image/portrait.jpg" alt="Kouakou Lorrain" class="testimonial-img"> -->
                                    <p class="testimonial-name mt-3"><strong>Mohamed Touré</strong></p>
                                </div>
                                <div class="testimonial-content">
                                    <img src="{{ url('assets/front/image/quote_7350737 1.png')}}" alt="" class="image1">
                                    <p class="testimonial-text">
                                        J'espère que la semaine commence bien de votre côté. 
                                        Je vous remercie pour toutes les démarches, 
                                        c'est apprécié ! Je reste à l'écoute . Excellente journée
                                    </p>
                                    <img src="{{ url('assets/front/image/quote_7350737 2.png')}}" alt="" class="image2">
                                </div>
                            </div>
                            
                            <div class="swiper-slide">
                                <div class="testimonial-header">
                                    
                                    <p class="testimonial-name mt-3"><strong>Philipe Dembele</strong></p>
                                </div>
                                <div class="testimonial-content">
                                    <img src="{{ url('assets/front/image/quote_7350737 1.png')}}" alt="" class="image1">
                                    <p class="testimonial-text">
                                        Vous faites un excellent travail en vous concentrant sur la satisfaction client, ce qui manque à beaucoup d'entreprises. Continuez sur cette voie.
                                    </p>
                                    <img src="{{ url('assets/front/image/quote_7350737 2.png')}}" alt="" class="image2">
                                </div>
                            </div>
    
                            <div class="swiper-slide">
                                <div class="testimonial-header">
                                    <p class="testimonial-name mt-3"><strong>Kouakou Lorrain</strong></p>
                                </div>
                                <div class="testimonial-content">
                                    <img src="{{ url('assets/front/image/quote_7350737 1.png')}}" alt="" class="image1">
                                    <p class="testimonial-text">
                                        Ipsum dolor sit amet consectetur elit, sapiente quasi!
                                        Lorem ipsum dolor sit amet consectetur adipisicing elit. 
                                        Ad, inventore consequuntur perferendis quod 
                                    </p>
                                    <img src="{{ url('assets/front/image/quote_7350737 2.png')}}" alt="" class="image2">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="testImg">
                <img src="{{ url('assets/front/image/house.png')}}" alt="">
            </div>
        </div>
    </section>

    <section class="py-5 decouvre">
        <div class="wrap">
            <div class="localisation-bien">
                <div class="presentation-endroit" data-aos="fade-right" data-aos-duration="1000" data-aos-once="true">
                    <div class="title">
                        <div class="barre"></div>
                        <span class="texte">Où trouvez nos biens ?</span>
                    </div>
                    <p>
                        Trouvez nos terrains dans les villes stratégiques :<br><br>  
                    </p>
                    <h6>- Abidjan</h6><br>
                    <h6>- Bingerville</h6><br>
                    <h6>- Bassam</h6><br> 
                    <h6>- Yamoussoukro</h6><br> 
                    <h6>- Grand-Bassam</h6><br>
                    <h6>- Assinie</h6><br>
                    <h6>- Anyama</h6><br>
                    <h6>- Songon…</h6>
                </div>
                <div class="maplocalisation" id="map" data-aos="fade-left" data-aos-duration="1000" data-aos-once="true">
    
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="wrap">
            <div class="title" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
                <div class="barre"></div>
                <span class="texte">Notre actualité</span>
            </div>
            <div class="cadreActu" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
                @foreach ($articlesRecents as $article)
                <div class="cadre1">
                    <div class="cadImage">
                        <img src="{{ url('uploads/articles/'. $article->image) }}" alt="img_article">
                    </div>
                    <div class="metres">
                        <p>Publié le  {{ $article->created_at->format('d/m/y') }}</p>
                    </div>
                    <div class="text-actu">
                        {!! Str::limit(strip_tags($article->contenu), 100) !!}
                    </div>
                    <div class="read mt-4">
                        <a href="{{ route('conseils.show', $article->slug) }}">Lire plus </a>
                        <i class="fa fa-arrow-right"></i>
                    </div>
                </div>
                @endforeach
                {{-- <div class="cadre1">
                    <div class="cadImage">
                        <img src="{{ url('assets/front/image/angorankoi.jpg')}}" alt="">
                    </div>
                    <div class="metres">
                        <p>Publié le  30/01/2025</p>
                    </div>
                    <div class="text-actu">
                        <b>Retour sur notre participation au Salon de l’Immobilier 2025 en Côte d’Ivoire (1er - 2 février 2025)</b>
                    </div>
                    <div class="read mt-4">
                        <a href="#">Lire plus </a>
                        <i class="fa fa-arrow-right"></i>
                    </div>
                </div>
                <div class="cadre1">
                    <div class="cadImage">
                        <img src="{{ url('assets/front/image/angorankoi.jpg')}}" alt="">
                    </div>
                    <div class="metres">
                        <p>Publié le  30/01/2025</p>
                    </div>
                    <div class="text-actu">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut 
                    </div>
                    
                    <div class="read mt-4">
                        <a href="#">Lire plus </a>
                        <i class="fa fa-arrow-right"></i>
                    </div>
                </div>
                <div class="cadre1">
                    <div class="cadImage">
                        <img src="{{ url('assets/front/image/angorankoi.jpg')}}" alt="">
                    </div>
                    
                    <div class="metres">
                        <p>Publié le  30/01/2025</p>
                    </div>
                    <div class="text-actu">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut 
                    </div>
                    
                    <div class="read mt-4">
                        <a href="#">Lire plus </a>
                        <i class="fa fa-arrow-right"></i>
                    </div>
                </div> --}}
            </div>
        </div>
    </section>
</main>
        
    
@endsection