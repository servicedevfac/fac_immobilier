@extends("layouts.back.app")

@section("content")
    
    <!-- Start Content-->
    <div class="container-fluid">
        
        <!-- start page title -->
        <div class="py-3 py-lg-4">
            <div class="row">
                <div class="col-lg-6">
                    <h4 class="page-title mb-0">Modifier Article</h4>
                </div>
                <div class="col-lg-6">
                    <div class="d-none d-lg-block">
                    <ol class="breadcrumb m-0 float-end">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Tableau de bord</a></li>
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
                        <a href="" class="btn btn-soft-danger"> Liste Articles</a>
                        <p class="sub-header"></p>

                        <form action="{{ route('articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="" class="form-label">Titre</label>
                                <input type="text" name="titre" class="form-control @error('titre') is-invalid @enderror" id="titre" value="{{ old('titre', $article->titre) }}" required>
                                @error('titre')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="imgarticle" class="form-label">Image Post</label>
                                <input type="file" name="imgarticle" class="form-control @error('imgarticle') is-invalid @enderror" id="imgarticle">
                                
                                @if($article->image)
                                    <div>
                                        <img src="{{ asset('uploads/articles/' . $article->image) }}" alt="Image actuelle" width="150">
                                    </div>
                                @endif
                                
                                @error('imgarticle')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="category" class="form-label">Categorie</label>
                                <select name="id_category" class="form-control @error('id_category') is-invalid @enderror" id="id_category" required>
                                    <option selected disabled>Choisir une categorie</option>
                                    @foreach($categories as $categorie)
                                        <option value="{{ $categorie->id }}" @if($article->category->id == $categorie->id) selected @endif>
                                            {{ $categorie->titre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="content" class="form-label">Contenu</label>
                                <div id="editor" style="height: 300px;">{!! old('content', $article->contenu) !!}</div>
                                    <input type="hidden" name="content" id="content" value="{{ old('content', $article->contenu) }}">
                                    @error('content')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                            </div>

                            <button type="submit" class="btn btn-secondary">Soumettre</button>
                        </form>

                    </div> <!-- end card-body-->
                </div> <!-- end card-->
            </div> <!-- end col-->
        </div>
        <!-- end row -->

    </div> <!-- container -->

@endsection