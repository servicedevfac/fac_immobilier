@extends("layouts.back.app")

@section("content")

<!-- Start Content-->
<div class="container-fluid">
        
    <!-- start page title -->
    <div class="py-3 py-lg-4">
        <div class="row">
            <div class="col-lg-6">
                <h4 class="page-title mb-0">Voir le bien en location N°{{ $location->id }}</h4>
            </div>
            <div class="col-lg-6">
                <div class="d-none d-lg-block">
                    <ol class="breadcrumb m-0 float-end">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                        <li class="breadcrumb-item active">Locations</li>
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
                    <a href="{{ route('locations.index') }}" class="btn btn-soft-danger"> Liste des biens en locations</a>
                    <p class="sub-header"></p>

                    <h5>Titre:</h5> <p>{{ $location->titre }}</p>
                    <h5>Image:</h5> <p><img src="{{ url('/uploads/locations/', $location->imglocation)  }}" alt="" height="100" width="100"></p>
                    <h5>Prix :</h5> <p>{{ number_format($location->prixlocation , 0, ',', ' ') }} F CFA</p>
                    <h5>Superficie :</h5> <p>{{ $location->superficie }}</p>
                    <h5>Type de bien: <h5> <p>{{ $location->typebien }}</p>
                    <h5>Localisation:</h5> <p>{{ $location->localisation }}</p>
                    <h5>Description:</h5> <p>{!! $location->content !!}</p>

                </div>
            </div>
        </div>
    </div>
    
</div> <!-- container -->

@endsection