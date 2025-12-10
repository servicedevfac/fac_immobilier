@extends('layouts.app')

@section('title', 'Offres')

@section('content')

<main>
  <section class="banniereoffre">
      <div class="overlayss"></div>
      <div class="banniere-contentabout">
          <h1 class="teteoffre" data-aos="fade-down" data-aos-duration="1000" data-aos-once="true">Decouvrez nos offres <br> immobilières</h1>
      </div>
  </section>

  <section class="py-5">
      <div class="wrap">
        <div class="offre-enterprise">
            <div class="locat pe-5" data-aos="fade-right" data-aos-duration="1000" data-aos-once="true">
                <p class="mt-5 mb-4">
                    Vous souhaitez acquérir un terrain ou une maison pour concrétiser vos projets immobiliers ? 
                    Nous mettons à votre disposition une large gamme de biens, allant des terrains prêts à bâtir
                     aux maisons déjà construites, adaptées à tous les budgets et besoins.<br><br> 
                     Nos propriétés sont sélectionnées avec soin et bénéficient de toutes les garanties 
                     légales nécessaires pour assurer votre tranquillité d’esprit. Nous vous accompagnons dans 
                     l'obtention de tout vos documents officiels tels que l’Arrêté de Concession Définitive (ACD), 
                     le certificat foncier ou tout autre titre de propriété reconnu, 
                     vous garantissant un achat sécurisé et sans litige.
                </p>
                <a href="#achat">acheter</a>
  
            </div>
            <div class="loc" data-aos="fade-left" data-aos-duration="1000" data-aos-once="true">
                <div class="loc-img">
                    <img src="{{ url('assets/front/image/angorankoi.jpg')}}" alt="">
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
                    <img src="{{ url('assets/front/image/angorankoi.jpg')}}" alt="">
                </div>
            </div>
  
            <div class="locats ps-5" data-aos="fade-left" data-aos-duration="1000" data-aos-once="true">
                <p class="mt-5 mb-4">
                    <b>Trouvez le bien en location qui vous convient avec Fac de l’Immobilier ! </b><br><br>
  
                    Vous êtes à la recherche d’une maison, d’un appartement ou d’un local commercial en location ? 
                    Que ce soit pour un usage personnel ou professionnel, nous mettons à votre disposition un large 
                    choix de biens soigneusement sélectionnés, bien situés et adaptés à votre budget. <br><br>
                    
                    Chez Fac de l’Immobilier, nous comprenons que la recherche d’un logement ou d’un espace commercial
                     peut être un véritable défi. C’est pourquoi nous vous accompagnons à chaque étape du processus, 
                     en tenant compte de vos besoins spécifiques.
                     
                </p>
                <a href="#location">louer</a>
  
            </div>
            
        </div>
      </div>
      
  </section>

  <section class="py-5" id="achat">
      <div class="wrap">
        <div class="title" data-aos="fade-right" data-aos-duration="1000" data-aos-once="true">
            <div class="barre"></div>
            <span class="texte">Nos biens en vente</span>
        </div>
        <div class="cadres" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
          @foreach ($biensventes as  $biensvente)
          <div class="cadre">
            <div class="cadImaget">
                <img src="{{ url('/uploads/ventes/', $biensvente->imgvente)  }}" alt="">
            </div>
            
            <div class="detail">
                <div class="nom">
                    <p style="font-weight: 600;" >{{ $biensvente->typebien }}</p>
                </div>
                <div class="metre">
                    <p style="font-weight: 600;" >{{ $biensvente->superficie }}</p>
                </div>
            </div>
            <div class="map">
                <div class="icone">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div class="maptexte">
                    <p>{{ $biensvente->localisation }}</p>
                </div>
            </div>
            <div class="price">
                <p style="font-weight: 600;">Prix: </p>
                <p style="font-weight: 600; color: #cc0000;">{{ number_format($biensvente->prixvente , 0, ',', ' ') }} Fcfa</p>
            </div>
            <div class="barres"></div>
            <a href="{{ route('detailsoffresvente', $biensvente->slug) }}">Obtenir mon bien</a>
            
          </div>
          @endforeach
  
        </div>
      </div>
  </section>

  <section class="py-5" id="location">
      <div class="wrap">
        <div class="title" data-aos="fade-right" data-aos-duration="1000" data-aos-once="true">
            <div class="barre"></div>
            <span class="texte">Nos biens en location</span>
        </div>
        <div class="cadres" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
          @foreach ($bienslocations as  $bienslocation)
            <div class="cadre">
              <div class="cadImaget">
                  <img src="{{ url('/uploads/locations/', $bienslocation->imglocation ) }}" alt="">
              </div>
            
              <div class="detail">
                  <div class="nom">
                      <p style="font-weight: 600;" >{{ $bienslocation->typebien }}</p>
                  </div>
                  <div class="metress">
                      <p style="font-weight: 600;" >{{ $bienslocation->superficie }}</p>
                  </div>
              </div>
              <div class="map">
                  <div class="icone">
                      <i class="fas fa-map-marker-alt"></i>
                  </div>
                  <div class="maptexte">
                      <p>{{ $bienslocation->localisation }}</p>
                  </div>
              </div>
              <div class="price">
                  <p style="font-weight: 600;">Prix: </p>
                  <p style="font-weight: 600; color: #cc0000;">{{ number_format($bienslocation->prixlocation , 0, ',', ' ') }} Fcfa</p>
              </div>
              <div class="barres"></div>
              <a href="{{ route('detailsoffreslocation', $bienslocation->slug) }}">Obtenir mon bien</a>
            </div>
          @endforeach
          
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
            <div class="parte">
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
                                <!-- <img src="image/portrait.jpg" alt="Kouakou Lorrain" class="testimonial-img"> -->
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

</main>

@endsection