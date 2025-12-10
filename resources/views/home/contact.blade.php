@extends('layouts.app')

@section('title', 'Contact')

@section('content')

<main>
    <section class="bannierecontact">
        <div class="image-container" data-aos="fade-right" data-aos-duration="1000" data-aos-once="true">
            <img src="{{ url('assets/front/image/home5.jpg') }}" alt="Immobilier">
        </div>
        <div class="banniere-contentcontact" data-aos="fade-left" data-aos-duration="1000" data-aos-once="true">
            <h1>CONTACTEZ-NOUS</h1>
            <p>pour acquérir votre bien immobilier facilemment</p>
        </div>
    </section>
    <div class="icons" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
        <div class="icone">
            <i class="fas fa-envelope"></i>
            <p>infos@fac-immo.com</p>
        </div>
        <div class="icone">
            <i class="fas fa-map-marker-alt"></i>
            <p>Angré Nouveau CHU</p>
        </div>
        <div class="icone">
            <i class="fas fa-mobile-alt"></i>
            <p>+225 07 07 49 47 72</p>
        </div>
        
    </div>
    <section class="py-5" id="devis">
        <div class="wrap">
            <div class="title" data-aos="fade-right" data-aos-duration="1000" data-aos-once="true">
                <div class="barre"></div>
                <span class="texte">Notre localisation</span>
            </div>
            <p style="padding: 0 80px;" class="localisation-texte" data-aos="fade-right" data-aos-duration="1000" data-aos-once="true">
                Un service réactif et à votre écoute : Nous répondons rapidement à toutes vos demandes pour vous aider à trouver le bien qui correspond à vos besoins.</p>
            <div class="localisationMap">
                <div class="mapLocat" data-aos="fade-right" data-aos-duration="1000" data-aos-once="true">
                    <div class="frame">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3972.1209934880944!2d-3.9607956000000004!3d5.3985306!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xfc1ed9f4c588413%3A0x5e0dd716e0b78c95!2sLa%20FAC%20de%20l&#39;Immobilier!5e0!3m2!1sfr!2sci!4v1742381784758!5m2!1sfr!2sci" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>        
                    </div>
                    <div class="titles1 mt-4">
                        <div class="barre"></div>
                        <span class="texte">Nos réseaux sociaux</span>
                    </div>
                    <div class="end" style="color: #c00;">
                        <a href="https://www.facebook.com/FaciImmobiler" target="blank" style="color: #c00;"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/fac_immobilier/" target="blank"><i class="fab fa-instagram" style="color: #c00;"></i></a>
                        <a href=""><i class="fab fa-youtube" style="color: #c00;"></i></a>
                    </div>
                </div>
                <div class="formulaire" data-aos="fade-left" data-aos-duration="1000" data-aos-once="true">
                    <form method="post" action="{{ route('contact.store') }}">
                        @csrf
                        <div class="present">
                            <div class="div">
                                <input type="text" id="nom" name="nom" placeholder="Entrez votre nom">
                            </div>
                            <div class="div">
                                <input type="text" id="prenom"  name="prenom" placeholder="Entrez votre prenom">
                            </div>
                        </div>
                        <div class="present">
                            <div class="div">
                                <input type="text" id="email" name="email" placeholder="Entrez votre email">
                            </div>
                            <div class="div">
                                <input type="text" id="telephone" name="telephone" placeholder="Entrez votre numero">
                            </div>
                        </div>
                        <select name="centreinteret" id="centreinteret">
                            <option value="" disabled selected class="default">Sélectionnez le service qui vous intéresse</option>
                            <option value="vente">Vente de biens immobilier</option>
                            <option value="location">Location de biens immobilier</option>
                            <option value="gestion locative">Gestion locative</option>
                            <option value="construction">Construction</option>
                            <option value="renovation rehabilitation">Renovation, Rehabilitation</option>
                            <option value="amenagement foncier">Amenagement foncier</option>
                            <option value="batiment travaux public">Batiment travaux public</option>
                        </select>
                        <textarea name="besoin" id="besoin" placeholder="Décrivez votre besoin" cols="30" rows="5"></textarea>
                        
                        <button type="submit">Envoyer</button>
                    </form>
                </div>
            </div>
        </div>
        
    </section>
</main>



{{-- <p>Je suis la page contact</p> --}}


{{-- <div class="formulaire">

    @if (session('status'))
        <div class="alert alert-success" role="alert">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('contact.store') }}">
        @csrf

        <div class="present">
            <div class="div">
                <input type="text" id="nom" name="nom" placeholder="Entrez votre nom">
                @error('nom')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="div">
                <input type="text" id="prenom"  name="prenom" placeholder="Entrez votre prenom">
                @error('prenom')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            
        </div>
        <div class="present">
            <div class="div">
                <input type="email" id="email" name="email" placeholder="Entrez votre email">
                @error('email')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="div">
                <input type="tel" id="telephone" name="telephone" placeholder="Entrez votre numero">
                @error('telephone')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <select name="centreinteret" id="centreinteret">
            <option selected disabled class="default">Choisir ton centre d'intérêt</option>
            <option value="vente">Vente de biens immobilier</option>
            <option value="location">Location de biens immobilier</option>
            <option value="gestion locative">Gestion locative</option>
            <option value="construction">Construction</option>
            <option value="renovation rehabilitation">Renovation, Rehabilitation</option>
            <option value="amenagement foncier">Amenagement foncier</option>
            <option value="batiment travaux public">Batiment travaux public</option>
        </select>
        <textarea name="besoin" id="besoin" placeholder="Décrivez votre besoin"></textarea>
        <button type="submit">Soumettre</button>
    </form>
</div> --}}

@endsection