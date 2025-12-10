@extends('layouts.app')

@section('title', 'Conseils')

@section('content')


<main>
  <section class="banniereconseil">
      <div class="overlays2"></div>
      <div class="banniere-contentabout" data-aos="fade-down" data-aos-duration="1000" data-aos-once="true">
          <h1 class="teteActu">Actualités et conseils</h1>
      </div>
  </section>
  <section class="py-5">
    <div class="wrap">
        <div class="title" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
            <div class="barre"></div>
            <span class="texte">Notre actualité</span>
        </div>
        <div class="cadreActu" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
  
          @foreach($conseils as $key => $conseil)
          <div class="cadre1" style="border: 1px solid #d9d9d9; border-radius: 5px;">
              <div class="cadImage">
                  <img src="{{ url('uploads/articles/'. $conseil->image) }}" alt="">
              </div>
              <div class="metres">
                  <p>Publié le  {{ $conseil->created_at->format('d/m/y') }}</p>
              </div>
              <div class="text-actu">
                  {!! Str::limit(strip_tags($conseil->contenu), 100) !!}
              </div>
              <div class="read mb-4 mt-4">
                  <a href="{{ route('conseils.show', $conseil->slug) }}">Lire plus </a>
                  <i class="fa fa-arrow-right"></i>
              </div>
          </div>
          @endforeach
  
        </div>
    </div>
      
  </section>

  <section class="py-5">
    <div class="wrap">
        <div class="title" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
            <div class="barre"></div>
            <span class="texte">le saviez vous</span>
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
                        <strong>Un contrat de bail est un contrat de location entre le locataire et le propriétaire.</strong>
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
    </div>
  </section>
  
</main>

@endsection