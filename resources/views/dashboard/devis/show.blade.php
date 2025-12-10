@extends("layouts.back.app")

@section("content")

<!-- Start Content-->
<div class="container-fluid">
        
    <!-- start page title -->
    <div class="py-3 py-lg-4">
        <div class="row">
            <div class="col-lg-6">
                <h4 class="page-title mb-0">Voir Devis N°{{ $devis->id }}</h4>
            </div>
            <div class="col-lg-6">
                <div class="d-none d-lg-block">
                    <ol class="breadcrumb m-0 float-end">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                        <li class="breadcrumb-item active">Articles</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row my-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <a href="{{ route('devis.index') }}" class="btn btn-soft-danger"> Retourner à la liste</a>
                    <p class="sub-header"></p>

                    <h5>Nom :</h5> <p>{{ $devis->nom }}</p>
                    <h5>Prenom :</h5> <p>{{ $devis->prenom }}</p>
                    <h5>Email :</h5> <p>{{ $devis->email }}</p>
                    <h5>Telephone :</h5> <p>{{ $devis->telephone }}</p>
                    <h5>Centre interet :</h5> <p>{{ $devis->centreinteret }}</p>
                    <h5>Besoin :</h5> <p>{{ $devis->besoin }}</p>

                </div>
            </div>
        </div>
    </div>
    
</div> <!-- container -->

@endsection