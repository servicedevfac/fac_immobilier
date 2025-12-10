@extends('layouts.app')


@section("title")
    {{ $article->titre }}
@endsection

@section('content')

<main>
    <section class="banniereconseil">
        <div class="overlays2"></div>
        <div class="banniere-contentabout">
            <h1 class="teteActu">Actualités et conseils</h1>
        </div>
    </section>

    <section class="py-5">
        <div class="wrap">
            <div class="offre-enterprise">
                <div class="locat" >
                    <h1 style="font-family: 'Bebas Neue', serif; margin-top: 20px; color: #cc0000; padding: 5px;">{{ $article->titre }}</h1>
                    <div class="actu">
                        <div class="actu-img">
                            <img src="{{ url('uploads/articles/'. $article->image) }}" alt="">
                        </div>
                    </div>
                    <div class="detail-actu mt-3">
                        <div class="detail-date">
                            <div class="date">
                                <i class="fas fa-calendar"></i>
                                <p style="font-weight: 300;" >{{ $article->created_at->format('d/m/y') }}</p>
                            </div>
                            <div class="redacteur">
                                <i class="fa-solid fa-user"></i>
                                <p style="font-weight: 300;" >{{ $article->user->name }}</p>
                            </div>
                        </div>
                        <div class="dossier">
                            <i class="fa-solid fa-folder"></i>
                            <p style="font-weight: 300;" >{{ $article->category->titre }}</p>
                        </div>
                        
                    </div>
                
                    <p class="mt-3 mb-4">
                        {!! $article->contenu !!}
                    </p>
    
                    <!-- <p><span style="color: #cc0000;">Document disponible:</span> ACD</p> -->
    
                </div>
                <div class="photo-sites">
                    <div class="titl mt-4">
                        <span class="texte">A propos de nous</span>
                        <div class="barres mt-3"></div>
                    </div>
                    <div class="about-resum mt-4">
                        <p>
                            Tout a commencé avec un constat simple : trop de personnes veulent investir
                             en Côte d’Ivoire, mais ont peur des risques. Trop d’histoires d’arnaques, 
                             de documents falsifi és et de litiges fonciers freinent les investisseurs 
                             et empêchent des familles de devenir propriétaires. <br><br>
                            C’est ainsi qu’est née Fac de l’Immobilier : off rir une solution clé en main, 
                            transparente et sécurisée pour tous ceux qui veulent acheter, vendre, construire 
                            ou gérer un bien immobilier en Côte d’Ivoire. 
                        </p>
                        <div class="reads mb-4 mt-4">
                            <a href="{{ route('apropos') }}">En savoir plus</a>
                            <i class="fa fa-arrow-right"></i>
                        </div>
    
                    </div>
                    
                    <div class="category mb-4">
                        <h5>categories</h5>
                        @foreach ($categories as $categorie)
                            <div class="category1 active">
                                <h6>{{ $categorie->titre }}</h6>
                                <i class="fas fa-arrow-right"></i>
                            </div>
                        @endforeach
                        
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="wrap">
            <div class="title">
                <div class="barre"></div>
                <span class="texte">des postes qui  vous intéresserons</span>
            </div>
            <div class="cadreActu">
                @foreach ($articlesRecents as $article)
                <div class="cadre1" style="border: 1px solid #d9d9d9; border-radius: 5px;">
                    <div class="cadImage">
                        <img src="{{ url('uploads/articles/'. $article->image) }}" alt="">
                    </div>
                    <div class="metres">
                        <p>Publié le  {{ $article->created_at->format('d/m/y') }}</p>
                    </div>
                    <div class="text-actu">
                        {!! Str::limit(strip_tags($article->contenu), 100) !!}
                    </div>
                    <div class="read mb-4 mt-4">
                        <a href="{{ route('conseils.show', $article->slug) }}">Lire plus </a>
                        <i class="fa fa-arrow-right"></i>
                    </div>
                </div>
                @endforeach
                
            </div>
        </div>
        
    </section>
</main>


@endsection
