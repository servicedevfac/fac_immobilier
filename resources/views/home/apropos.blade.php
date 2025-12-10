@extends("layouts.app")

@section('title', 'A Propos')

@section("content")
<main>
    <section class="banniereab">
        <div class="banniere-contentabout" data-aos="fade-down" data-aos-duration="1000" data-aos-once="true">
            <h1>A PROPOS DE NOUS</h1>
        </div>
    </section>

    <section class="py-5 decouvres">
        <div class="wrap">
            <div class="about-enterprise">
                <div class="dg">
                    <div class="dg-img" data-aos="fade-down" data-aos-duration="1000" data-aos-once="true">
                        <img src="{{ url('assets/front/image/boss.jpg')}}" alt="">
                    </div>
                    <div class="dg-exp" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
                        <img src="{{ url('assets/front/image/house_experience.png')}}" alt="">
                    </div>
                </div>
    
                <div class="entreprise-decrit" data-aos="fade-left" data-aos-duration="1000" data-aos-once="true" >
                    <p class="mt-3">
                        Tout a commencé avec un constat simple : trop de personnes veulent investir en Côte d’Ivoire, 
                        mais ont peur des risques. Trop d’histoires d’arnaques, de documents falsifi és et de litiges 
                        fonciers freinent les investisseurs et empêchent des familles de devenir propriétaires.<br><br>
                        C’est ainsi que naît la Fac de l’Immobilier en 2018 par des professionnels ivoiriens qui ont acquis une
                        vaste expérience dans le foncier, la promotion immobilière, la sécurisation des biens immeubles. <br><br>
    
                        <b>La Fac Immobilier</b> offre une solution clé en main, transparente et 
                        sécurisée pour tous ceux qui veulent acheter, vendre, construire ou gérer un bien immobilier en Côte d’Ivoire.
                         <br><br> Aujourd’hui, nous avons aidé près de Trois mille (3000)  personnes à devenir propriétaires sans stress et sans litige.
                         
                         <br>

                         <p style="text-align: right; font-weight: bold;">TANO ALPHONSE</p>
                         <p style="text-align: right; font-weight: bold; font-style:italic;">DIRECTEUR GENERAL</p>  
                    </p>
    
                </div>
            </div>
            <div class="title" data-aos="fade-right" data-aos-duration="1000" data-aos-once="true">
                <div class="barre"></div>
                <span class="texte">Nos valeurs</span>
            </div>
            <div class="values" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
                <div class="val1">
                    <img src="{{ url('assets/front/image/expertises.png')}}" alt="">
                    <h1>Bienveillance</h1>
                </div>
                <div class="val1">
                    <img src="{{ url('assets/front/image/Access.png')}}" alt="">
                    <h1 class="mt-3">empathie</h1>
                </div>
                <div class="val1">
                    <img src="{{ url('assets/front/image/gear.png')}}" alt="">
                    <h1>Ecoute</h1>
                </div>
                <div class="val1">
                    <img src="{{ url('assets/front/image/gear.png')}}" alt="">
                    <h1>Transparence</h1>
                </div>
                <div class="val1">
                    <img src="{{ url('assets/front/image/gear.png')}}" alt="">
                    <h1>Accompagnement</h1>
                </div>
                <!-- <div class="val1">
                    <img src="image/gear.png" alt="">
                    <h1>Le service</h1>
                </div> -->
            </div>
        </div>
    </section>

    <section class=" py-5 description">
        <div class="wrap">
            <div class="title" data-aos="fade-right" data-aos-duration="1000" data-aos-once="true">
                <div class="barress"></div>
                <span class="textes">Découvrez notre équipe</span>
            </div>
            <div class="cadreEquipe" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
            
                <div class="cadreE">
                    <div class="cadImageE">
                        <img src="{{ url('assets/front/image/roxa.jpg')}}" alt="">
                    </div>
                    <div class="infoEquipe">
                        <h6>ROXANE AKOUE</h6>
                        <p>Commercial</p>
                    </div>
                </div>
                <div class="cadreE">
                    <div class="cadImageE">
                        <img src="{{ url('assets/front/image/jennifer.jpg')}}" alt="">
                    </div>
                
                    <div class="infoEquipe">
                        <h6>EGNANFIN JENNIFER</h6>
                        <p>Commercial</p>
                    </div>
                </div>
                <div class="cadreE">
                    <div class="cadImageE">
                        <img src="{{ url('assets/front/image/limo.jpg')}}" alt="">
                    </div>
                    <div class="infoEquipe">
                        <h6>ABOTSI MYRIAM</h6>
                        <p>Commercial</p>
                    </div>
                </div>
    
                <div class="cadreE">
                    <div class="cadImageE">
                        <img src="{{ url('assets/front/image/jessi.jpg')}}" alt="">
                    </div>
                
                    <div class="infoEquipe">
                        <h6>EBIELE JESSICA</h6>
                        <p>Commercial</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="wrap">
            <div class="testimonials">
                <div class="testimonial" data-aos="fade-right" data-aos-duration="1000" data-aos-once="true">
                    <div class="titles">
                        <div class="barre"></div>
                        <span class="texte">Découvrez nos sites</span>
                    </div>
                    <p>Nous vous fournissons des sites avec pleins de bénefices et avantages:</p>
                    <ul class="sites">
                        <li>Sites approuvés</li>
                        <li>Sites viabilisés</li>
                        <li>Ouverture de voie</li>
                        <li>Sites borné</li>
                        <li>Zone habitable</li>
                        <li>Zone sécurisée et sans risque</li>
                    </ul>
                </div>
                <div class="parte">
                    <div class="first" data-aos="fade-down" data-aos-duration="1000" data-aos-once="true">
                        <div class="first-img">
                            <div class="overlay"></div>
                            <a href="#">
                                <img src="{{ url('assets/front/image/angorankoi.jpg')}}" alt="">
                            </a>
                            <p>angorankoi</p>
                        </div>
                        <div class="first-img">
                            <div class="overlay"></div>
                            <a href="#">
                                <img src="{{ url('assets/front/image/angorankoi.jpg')}}" alt="">
                            </a>
                            <p>Djorobité 1</p>
                        </div>
                    </div>
                    <div class="second" data-aos="fade-left" data-aos-duration="1000" data-aos-once="true">
                        
                        <div class="second-img">
                            <div class="overlay"></div>
                            <a href="#">
                                <img src="{{ url('assets/front/image/angorankoi.jpg')}}" alt="">
                            </a>
                            <p>assinie</p>
                        </div>
                        <div class="second-img">
                            <div class="overlay"></div>
                            <a href="#">
                                <img src="{{ url('assets/front/image/angorankoi.jpg')}}" alt="">
                            </a>
                            <p>yamoussoukro</p>
                        </div>
                        <div class="second-img">
                            <div class="overlay"></div>
                            <a href="#">
                                <img src="{{ url('assets/front/image/angorankoi.jpg')}}" alt="">
                            </a>
                            <p>Bassam Motobe</p>
                        </div>
                    </div>
    
                    <div class="first" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
                        <div class="first-img">
                            <div class="overlay"></div>
                            <a href="#">
                                <img src="{{ url('assets/front/image/angorankoi.jpg')}}" alt="">
                            </a>
                            <p>Bingerville</p>
    
                        </div>
                        <div class="first-img">
                            <div class="overlay"></div>
                            <a href="#">
                                <img src="{{ url('assets/front/image/angorankoi.jpg')}}" alt="">
                            </a>
                            <p>Songon Gravier</p>
                        </div>
                    </div>
    
                </div>
                
            </div>
        </div>
    </section>

    <section class="py-5 decouvres">
        <div class="wrap">
            <div class="title" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
                <div class="barre"></div>
                <span class="texte">Nos partenaires</span>
            </div>
            <div class="patern mb-4" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
                <div class="patern-image">
                    <img src="{{ url('assets/front/image/logo_DAVCOM.png')}}" alt="">
                </div>
                <div class="patern-image">
                    <img src="{{ url('assets/front/image/lilas-immo.jpeg')}}" alt="">
                </div>
                <div class="patern-image">
                    <img src="{{ url('assets/front/image/logo-aeternum.jpeg')}}" alt="">
                </div>
                <div class="patern-image">
                    <img src="{{ url('assets/front/image/logo_BIA.png')}}" alt="">
                </div>
                <div class="patern-image">
                    <img src="{{ url('assets/front/image/logo_AFB.png')}}" alt="">
                </div>
                
            </div>
        </div>
    </section>

</main>

@endsection