@extends("layouts.back.app")

@section("content")
    
    <!-- Start Content-->
    <div class="container-fluid">
        
        <!-- start page title -->
        <div class="py-3 py-lg-4">
            <div class="row">
                <div class="col-lg-6">
                    <h4 class="page-title mb-0">Liste Article</h4>
                </div>
                <div class="col-lg-6">
                    <div class="d-none d-lg-block">
                    <ol class="breadcrumb m-0 float-end">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"></a>Tableau de bord</a></li>
                        <li class="breadcrumb-item active">Articles</li>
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
                        <a href="{{ route('articles.create') }}" class="btn btn-soft-danger"> Ajouter Article</a>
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
                                        <th>Titre</th>
                                        <th>Description</th>
                                        <th>Categorie</th>
                                        <th>Publié</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($articles->isEmpty())
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune Article disponible</td>
                                        </tr>
                                    @else
                                        @foreach ($articles as $key => $article)
                                            <tr>
                                                <th scope="row">{{ $key + 1 }}</th>
                                                <td><img src="{{ url('/uploads/articles/', $article->image ) }}" width="50" height="50"></td>
                                                <td>{{ Str::limit(strip_tags($article->titre), 10) }}</td>
                                                <td><p>{!! Str::limit(strip_tags($article->contenu), 50) !!}</p></td>
                                                <td>{{ $article->category ? $article->category->titre : 'Aucune catégorie' }}</td>                         
                                                <td>
                                                    
                                                    <form action="{{ route('articles.toggle', $article->id) }}" method="POST" style="display: inline-block;">
                                                        @csrf
                                                        <div class="form-check form-switch">
                                                            <input class="form-check-input" type="checkbox" role="switch" id="activeSwitch{{ $article->id }}" name="active" {{ $article->statut ? 'checked' : '' }} onchange="this.form.submit()">
                                                            <label class="form-check-label" for="activeSwitch{{ $article->id }}">
                                                                {{ $article->statut ? 'Oui' : 'Non' }}
                                                            </label>
                                                        </div>
                                                    </form>
                    
                                                    
                                                </td>
                                                <td>
                                                    
                                                    <a href="{{ route('articles.show', $article->id) }}" class="btn btn-primary btn-sm"><i class="mdi mdi-eye"></i></a>
                                                    <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-success btn-sm"><i class="mdi mdi-file-edit"></i></a>

                                                    <form action="{{ route('articles.destroy', $article->id) }}" method="POST" style="display: inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm"  onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?')">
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