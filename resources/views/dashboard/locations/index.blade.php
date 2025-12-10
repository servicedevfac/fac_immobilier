@extends("layouts.back.app")

@section("content")
    
    <!-- Start Content-->
    <div class="container-fluid">
        
        <!-- start page title -->
        <div class="py-3 py-lg-4">
            <div class="row">
                <div class="col-lg-6">
                    <h4 class="page-title mb-0">Liste des biens en location</h4>
                </div>
                <div class="col-lg-6">
                    <div class="d-none d-lg-block">
                    <ol class="breadcrumb m-0 float-end">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Tableau de bord</a></li>
                        <li class="breadcrumb-item active">Biens en location</li>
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
                        <a href="{{ route('locations.create') }}" class="btn btn-soft-danger"> Ajouter un bien</a>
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
                                        <th>Type</th>
                                        <th>Prix</th>
                                        <th>Superficie</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($locations->isEmpty())
                                        <tr>
                                            <td colspan="6" class="text-center">Aucune propriété en location pour l'instant</td>
                                        </tr>
                                    @else

                                        @foreach ($locations as $key => $location)
                                            <tr>
                                                <th scope="row">{{ $key + 1 }}</th>
                                                <td><img src="{{ url('/uploads/locations/', $location->imglocation)  }}" alt="" width="50" height="50"></td>
                                                <td>{{ $location->typebien }}</td>
                                                <td>{{ number_format($location->prixlocation , 0, ',', ' ') }} F CFA</td>
                                                <td>{{ $location->superficie }}</td>
                                                
                                                <td>
                                                    <a href="{{ route('locations.show', $location->id) }}" class="btn btn-primary btn-sm"><i class="mdi mdi-eye"></i></a>
                                                    <a href="{{ route('locations.edit', $location->id) }}" class="btn btn-success btn-sm"><i class="mdi mdi-file-edit"></i></a>
                                                    
                                                    <form action="{{ route('locations.show', $location->id) }}" method="POST" style="display: inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm"  onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce bien en location ?')">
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
        
    </div> <!-- container -->
    
@endsection