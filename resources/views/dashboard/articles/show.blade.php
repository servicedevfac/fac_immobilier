@extends("layouts.back.app")

@section('content')

<!-- Start Content-->
<div class="container-fluid">
        
  <!-- start page title -->
  <div class="py-3 py-lg-4">
      <div class="row">
          <div class="col-lg-6">
              <h4 class="page-title mb-0">Voir Article</h4>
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

  <div class="row my-3">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <a href="{{ route('articles.index') }}" class="btn btn-soft-danger"> Retourner à la liste</a>
          <p class="sub-header"></p>

          <h5>Titre :</h5> <p>{{ $article->titre }}</p>
          <h5>Image :</h5> <p><img src="{{ url('uploads/articles/'. $article->image) }}" alt="" class="img-fluid" height="500" width="500"></p>
          <h5>Contenu :</h5> <p>{!! $article->contenu !!}</p>
    
          <div class="row">
            <div class="col-md-8">
                @if($articleImages->isNotEmpty())
                    @foreach($articleImages as $articleImage) <!-- Assurez-vous que $article->images contient toutes les images -->

                      @foreach(json_decode($articleImage->filename) as $image)
                        
                        <img src="{{ asset('uploads/articles/photos/' . $image) }}" class="img-fluid mb-3" alt="Image de l'article" width="200">
                      
                        @endforeach

                        <!-- Formulaire pour supprimer l'image -->
                      <form action="{{ route('images.destroy', $articleImage->id) }}" method="POST" style="display: inline;">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette image ?')">
                              Supprimer
                          </button>
                      </form>

                    @endforeach
                @else
                    <p>Aucune image</p>
                @endif
                  
            </div> 
            <div class="col-md-4">
                <!-- Formulaire d'upload d'image -->
                <a href="#" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#uploadImageModal{{ $article->id }}"><i class="mdi mdi-upload"></i> Ajouter une image</a>
            </div>  
          </div>
        </div>
      </div> 
    </div>
</div>
    
</div> <!-- container -->

<!-- Modal d'upload d'image -->
<div class="modal fade" id="uploadImageModal{{ $article->id }}" tabindex="-1" aria-labelledby="uploadImageModalLabel{{ $article->id }}" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="uploadImageModalLabel{{ $article->id }}">Ajouter une image à l'article : {{ $article->titre }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form action="{{ route('articles.uploadImage', $article->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
              <label for="image" class="form-label">Choisir une image</label>
              <input type="file" name="image[]" class="form-control" id="image" multiple accept="image/*" required>
              <small class="form-text text-muted">Vous pouvez sélectionner plusieurs images (ex: 10).</small>
            </div>

            <button type="submit" class="btn btn-primary">Télécharger</button>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
        </div>
      </div>
    </div>
</div>
  

@endsection