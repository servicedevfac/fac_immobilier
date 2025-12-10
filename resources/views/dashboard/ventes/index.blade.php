@extends("layouts.back.app")

@section("content")
    
    <!-- Start Content-->
    <div class="container-fluid">
        
        <!-- start page title -->
        <div class="py-3 py-lg-4">
            <div class="row">
                <div class="col-lg-6">
                    <h4 class="page-title mb-0">Liste des biens en vente</h4>
                </div>
                <div class="col-lg-6">
                    <div class="d-none d-lg-block">
                    <ol class="breadcrumb m-0 float-end">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                        <li class="breadcrumb-item active">Biens en vente</li>
                    </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <a href="{{ route('ventes.create') }}" class="btn btn-soft-danger"> Ajouter un bien</a>
                        <p class="sub-header"></p>

                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Image</th>
                                        <th>Localisation</th>
                                        <th>Type</th>
                                        <th>Prix</th>
                                        <th>Superficie</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($ventes->isEmpty())
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune propriété en vente pour l'instant</td>
                                        </tr>
                                    @else

                                        @foreach ($ventes as $key => $vente)
                                            <tr>
                                                <th scope="row">{{ $key + 1 }}</th>
                                                <td><img src="{{ url('/uploads/ventes/', $vente->imgvente)  }}" alt="" width="50" height="50"></td>
                                                <td>{{ $vente->localisation }}</td>
                                                <td>{{ $vente->typebien }}</td>
                                                <td>{{ number_format($vente->prixvente , 0, ',', ' ') }} F CFA</td>
                                                <td>{{ $vente->superficie }}</td>
                                                
                                                <td>
                                                    <a href="{{ route('ventes.show', $vente->id) }}" class="btn btn-primary btn-sm"><i class="mdi mdi-eye"></i></a>
                                                    <a href="{{ route('ventes.edit', $vente->id) }}" class="btn btn-success btn-sm"><i class="mdi mdi-file-edit"></i></a>
                                                    
                                                    <form action="{{ route('ventes.destroy', $vente->id) }}" method="POST" style="display: inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm"  onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')">
                                                            <i class="mdi mdi-delete"></i>
                                                        </button>
                                                    </form>
                                                    
                                                </td>
                                            </tr>
                                        @endforeach

                                    @endif
                                </tbody>
                            </table>
                        </div> <!-- end table-responsive-->
                    </div>
                </div> <!-- end card -->
            </div> <!-- end col -->
        </div>
        <!-- end row -->
        
    </div> <!-- container -->
    
    <!-- End Page content -->
    @endsection