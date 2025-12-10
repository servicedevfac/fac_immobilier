@extends("layouts.back.app")

@section("content")

<!-- Start Content-->
<div class="container-fluid">
        
    <!-- start page title -->
    <div class="py-3 py-lg-4">
        <div class="row">
            <div class="col-lg-6">
                <h4 class="page-title mb-0">Voir le bien en vente N°{{ $vente->id }}</h4>
            </div>
            <div class="col-lg-6">
                <div class="d-none d-lg-block">
                    <ol class="breadcrumb m-0 float-end">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Tableau de bord</a></li>
                        <li class="breadcrumb-item active">Ventes</li>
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
                    <a href="{{ route('ventes.index') }}" class="btn btn-soft-danger"> Liste des biens en ventes</a>
                    <p class="sub-header"></p>

                    <h5>Titre:</h5> <p>{{ $vente->titre }}</p>
                    <h5>Image:</h5> <p><img src="{{ url('/uploads/ventes/', $vente->imgvente)  }}" alt="" height="100" width="100"></p>
                    <h5>Prix :</h5> <p>{{ number_format($vente->prixvente , 0, ',', ' ') }} F CFA</p>
                    <h5>Superficie :</h5> <p>{{ $vente->superficie }}</p>
                    <h5>Type de bien: :</h5> <p>{{ $vente->typebien }}</p>
                    <h5>Localisation :</h5> <p>{{ $vente->localisation }}</p>
                   
                </div>
            </div>
        </div>
    </div>
    
</div> <!-- container -->

@endsection