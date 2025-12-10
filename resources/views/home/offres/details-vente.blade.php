@extends("layouts.app")

@section('title') 
{{ $vente->localisation }}
@endsection

@section("content")

<main>
    <section class="banniereoffre">
        <div class="overlayss"></div>
        <div class="banniere-contentabout" data-aos="fade-down" data-aos-duration="1000" data-aos-once="true">
            <h1 class="teteoffre">Decouvrez nos offres <br> immobilières</h1>
        </div>
    </section>

    <section class="py-5">
        <div class="offre-enterprise">
            <div class="locat" data-aos="fade-right" data-aos-duration="1000" data-aos-once="true">
                <div class="loca">
                    <div class="loca-img">
                        <img src="{{ url('/uploads/ventes/', $vente->imgvente)  }}" alt="">
                    </div>
                </div>
                <h1 style="font-family: 'Bebas Neue', serif; margin-top: 20px;">{{ $vente->localisation }}</h1>
                <div class="details mt-3">
                    <div class="nom">
                        <p style="font-weight: 600;" >{{ $vente->superficie }}</p>
                    </div>
                    <div class="metre">
                        <p style="font-weight: 600;" >{{ number_format($vente->prixvente  , 0, ',', ' ') }} fcfa</p>
                    </div>

                    @if($vente->typebien == "maison")
                        <div class="pieces-villa">
                            <p style="font-weight: 600;" >{{ $vente->nbrepieces }}</p>                                                                                                   </p>
                        </div>
                    @endif

                </div>
                <p class="mt-3 mb-4">
                    {!! $vente->content !!}  
                </p>

                @if($vente->typebien == "terrain")
                    <span style="color: #cc0000;">Documents disponibles :</span>
                    @if($vente->documents && count(json_decode($vente->documents)) > 0)
                        
                        @php
                            $plusieursdoc = json_decode($vente->documents);
                        @endphp

                        @foreach ($plusieursdoc as $index => $doc)
                            {{ $doc }}
                            @if ($index < count($plusieursdoc) - 1)
                                , <!-- Ajouter une virgule entre les documents sauf après le dernier -->
                            @endif
                        @endforeach
                    @else
                        Aucun document disponible pour cette vente. <!-- Message si aucun document n'est trouvé -->
                    @endif
                @endif
                       
                
                <div class="map-link" style="margin-top: 25px; font-weight: bold;">
                    <a href="{{ $vente->lienmaps }}" target="_blank" >localisation du site</a>
                </div>

            </div>
            
            <div class="photo-site" >
                <div class="titles1" data-aos="fade-left" data-aos-duration="1000" data-aos-once="true">
                    <div class="barre"></div>
                    <span class="texte">Photo du site</span>
                </div>

                @if ($vente->plusieursimgs)
                    @php
                        $plusieursimgs = json_decode($vente->plusieursimgs);
                    @endphp

                    @if (count($plusieursimgs) > 0)
                        @foreach ($plusieursimgs as $image)
                        <div class="loca mt-4">
                            <div class="loca-img" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
                                <img src="{{ asset('uploads/ventes/' . $image) }}" alt="">
                            </div>
                        </div>
                        @endforeach
                    @else
                        <p>Aucune image disponible pour cet bien.</p>
                    @endif

                @else
                    <p>Aucune image disponible pour cet bien.</p>
                @endif

            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="title" data-aos="fade-right" data-aos-duration="1000" data-aos-once="true">
            <div class="barre"></div>
            <span class="texte">video de nos sites</span>
        </div>
        <div class="video-container" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
            <a href="{{ $vente->lienvideo }}" target="_blank">
                <img src="{{ url('assets/front/image/angorankoi.jpg') }}" alt="Prévisualisation vidéo" class="video-thumbnail">
                <div class="play-button">
                    <img src="{{ url('assets/front/image/Polygon 2.png')}}" alt="Play">
                </div>
            </a>
        </div>
    </section>

    <section class=" py-5 description">

        <div class="titles1" data-aos="fade-right" data-aos-duration="1000" data-aos-once="true">
            <div class="barress"></div>
            <span class="textes">Pourquoi choisir ce terrain</span>
        </div>
        
        <div class="value" data-aos="fade-down" data-aos-duration="1000" data-aos-once="true">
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
    </section>

    <section class="py-5">
        <div class="title" data-aos="fade-down" data-aos-duration="1000" data-aos-once="true">
            <div class="barre"></div>
            <span class="texte">LES ETAPES à suivre pour l’acquisition</span>
        </div>

        <div class="accordion" id="accordionPanelsStayOpenExample" style="padding: 0px 80px;" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
            <div class="accordion-item">
                <h2 class="accordion-header" id="panelsStayOpen-headingOne">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseOne" aria-expanded="true" aria-controls="panelsStayOpen-collapseOne">
                        1. Qu'est ce qu'un bail ?
                        <span class="accordion-icon"></span>
                    </button>
                </h2>
                <div id="panelsStayOpen-collapseOne" class="accordion-collapse collapse show" aria-labelledby="panelsStayOpen-headingOne">
                    <div class="accordion-body">
                        <strong>Un Contrat de bail est un contrat de location entre le locataire et le propriétaire.</strong>
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="panelsStayOpen-headingTwo">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseTwo" aria-expanded="false" aria-controls="panelsStayOpen-collapseTwo">
                  2. qu'est ce qu'un locataire ?
                        <span class="accordion-icon"></span>
                    </button>
                </h2>
                <div id="panelsStayOpen-collapseTwo" class="accordion-collapse collapse" aria-labelledby="panelsStayOpen-headingTwo">
                    <div class="accordion-body">
                        <strong>Un locataire est une personne qui loue un bien immobilier.</strong>
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="panelsStayOpen-headingThree">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseThree" aria-expanded="false" aria-controls="panelsStayOpen-collapseThree">
                        3. Qu'est ce qu'un propriétaire ? 
                        <span class="accordion-icon"></span>
                    </button>
                </h2>
                <div id="panelsStayOpen-collapseThree" class="accordion-collapse collapse" aria-labelledby="panelsStayOpen-headingThree">
                    <div class="accordion-body">
                        <strong>Un propriétaire est une personne qui possède le bien immobilier et le met en location ou en vente.
                        </strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="lien mt-3" data-aos="fade-down" data-aos-duration="1000" data-aos-once="true">
            <a href="{{ route('contact') }}">Contactez-Nous</a>
        </div>
        

    </section>

    <section class="py-5">
        <div class="title" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
            <div class="barre"></div>
            <span class="texte">des biens qui pourront vous interessé</span>
        </div>
        <div class="cadres" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
            @foreach ($bienvente as $bienvent)
            <div class="cadre">
                <div class="cadImaget">
                    <img src="{{ url('/uploads/ventes/', $bienvent->imgvente)  }}" alt="">
                </div>
                
                <div class="detail">
                    <div class="nom">
                        <p style="font-weight: 600;" >{{ $bienvent->typebien }}</p>
                    </div>
                    <div class="metre">
                        <p style="font-weight: 600;" >{{ $bienvent->superficie }}</p>
                    </div>
                </div>
                <div class="map">
                    <div class="icone">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="maptexte">
                        <p>{{ $bienvent->localisation }}e</p>
                    </div>
                </div>
                <div class="price">
                    <p style="font-weight: 600;">Prix: </p>
                    <p style="font-weight: 600; color: #cc0000;">{{ number_format($bienvent->prixvente , 0, ',', ' ') }} Fcfa</p>
                </div>
                <div class="barres"></div>
                <a href="{{ route('detailsoffresvente', $bienvent->slug) }}">Obtenir mon bien</a>
                
            </div>
            @endforeach
            
        </div>
    </section>

    

</main>


@endsection