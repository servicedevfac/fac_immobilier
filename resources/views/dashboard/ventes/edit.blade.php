@extends("layouts.back.app")

@section("content")
    
    <!-- Start Content-->
    <div class="container-fluid">
        
        <!-- start page title -->
        <div class="py-3 py-lg-4">
            <div class="row">
                <div class="col-lg-6">
                    <h4 class="page-title mb-0">Modifier les informations</h4>
                </div>
                <div class="col-lg-6">
                    <div class="d-none d-lg-block">
                    <ol class="breadcrumb m-0 float-end">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                        <li class="breadcrumb-item active">Ventes</li>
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
                        <a href="{{ route('ventes.index') }}" class="btn btn-soft-danger"> Liste des biens en Ventes</a>
                        <p class="sub-header"></p>


                        <form action="{{ route('ventes.update', $vente->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf 
                            @method('PUT')

                            <div class="mb-3">
                                <label for="typebien" class="form-label">Type de biens</label>
                                <select name="typebien" id="typebien" class="form-control">
                                    <option selected disabled>Choisir un type de bien </option>
                                    <option value="maison" {{ $vente->typebien == 'maison' ? 'selected' : '' }}>Maison</option>
                                    <option value="terrain" {{ $vente->typebien == 'terrain' ? 'selected' : '' }}>Terrain</option>
                                </select>
            
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="localisation" class="form-label">Localisation</label>
                                        <input type="text" name="localisation" class="form-control" id="localisation" value="{{ old('localisation', $vente->localisation) }}">
                                        @error('localisation')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="imgvente" class="form-label">Image Principale</label>
                                    <input type="file" name="imgvente" class="form-control" id="imgvente">
                                    @error('imgvente')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror

                                    <!-- Afficher l'image actuelle s'il y en a une -->
                                    @if ($vente->imgvente)
                                        <div>
                                            <img src="{{ asset('uploads/ventes/' . $vente->imgvente) }}" alt="Image actuelle" width="100">
                                        </div>
                                    @endif

                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="prixvente" class="form-label">Prix</label>
                                    <input type="number" name="prixvente" class="form-control" id="prixvente" value="{{ old('prixvente', $vente->prixvente) }}">
                                    @error('prixvente')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="superficie" class="form-label">Superficie</label>
                                 
                                        <input type="number" name="superficie" class="form-control" id="superficie" value="{{ old('superficie', explode(' ', $vente->superficie)[0]) }}">
                                        {{-- <select name="mesure_superficie" class="form-control @error('mesure_superficie') is-invalid @enderror">
                                            <option value="m²" {{ old('mesure_superficie', explode(' ', $vente->superficie)[1] ?? '') == 'm²' ? 'selected' : '' }}>m²</option>
                                            <option value="ha" {{ old('mesure_superficie', explode(' ', $vente->superficie)[1] ?? '') == 'ha' ? 'selected' : '' }}>ha</option>
                                        </select> --}}
                                    

                                    @error('superficie')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-2">
                                    <label for="mesure_superficie" class="form-label">Mesure</label>
                                    <select name="mesure_superficie" class="form-control">
                                        <option value="m²" {{ old('mesure_superficie', explode(' ', $vente->superficie)[1] ?? '') == 'm²' ? 'selected' : '' }}>m²</option>
                                        <option value="ha" {{ old('mesure_superficie', explode(' ', $vente->superficie)[1] ?? '') == 'ha' ? 'selected' : '' }}>ha</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="lienmap" class="form-label">Lien maps</label>
                                <input type="text" name="lienmap" class="form-control" id="lienmap" value="{{ old('lienmap', $vente->lienmaps) }}">
                                @error('lienmap')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="plusieursimgs" class="form-label">Ajouter plusieurs images</label>
                                    <input type="file" name="plusieursimgs[]" class="form-control" id="plusieursimgs" multiple>
                                    @error('plusieursimgs')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror

                                    @if ($vente->plusieursimgs)

                                        @php
                                            $plusieursimgs = json_decode($vente->plusieursimgs);
                                        @endphp

                                        <div class="row">
                                            @foreach ($plusieursimgs as $image)
                                                <div class="col-md-3">
                                                    <img src="{{ asset('uploads/ventes/' . $image) }}" alt="Image" width="100">
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif

                                </div>
                                <div class="col-md-6">
                                    <label for="superficie" class="form-label">Lien video</label>
                                    <input type="url" name="lienvideo" class="form-control" id="lienvideo" value="{{ old('lienvideo', $vente->lienvideo) }}" >
                                    @error('lienvideo')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <div class="col-md-6" id="nbrepieces-container">
                                    <label for="nbrepieces">Nbre de pieces</label>
                                    <select class="form-control" name="nbrepieces" id="nbrepieces">
                                        <option selected disabled>Choisissez le nombre de pièces</option>
                                        <option value="studio" {{ $vente->nbrepieces == 'studio' ? 'selected' : '' }}>studio</option>
                                        <option value="1 piece" {{ $vente->nbrepieces == '1 piece' ? 'selected' : '' }}>1 piece</option>
                                        <option value="2 pieces" {{ $vente->nbrepieces == '2 pieces' ? 'selected' : '' }}>2 pieces</option>
                                        <option value="3 pieces" {{ $vente->nbrepieces == '3 pieces' ? 'selected' : '' }}>3 pieces</option>
                                        <option value="4 pieces" {{ $vente->nbrepieces == '4 pieces' ? 'selected' : '' }}>4 pieces</option>
                                        <option value="5 pieces" {{ $vente->nbrepieces == '5 pieces' ? 'selected' : '' }}>5 pieces</option>
                                        <option value="6 pieces" {{ $vente->nbrepieces == '6 pieces' ? 'selected' : '' }}>6 pieces</option>
                                        <option value="7 pieces" {{ $vente->nbrepieces == '7 pieces' ? 'selected' : '' }}>7 pieces</option>
                                        <option value="8 pieces" {{ $vente->nbrepieces == '8 pieces' ? 'selected' : '' }}>8 pieces</option>
                                        <option value="9 pieces" {{ $vente->nbrepieces == '9 pieces' ? 'selected' : '' }}>9 pieces</option>
                                        <option value="10 pieces" {{ $vente->nbrepieces == '10 pieces' ? 'selected' : '' }}>10 pieces</option>
                                        <option value="11 pieces" {{ $vente->nbrepieces == '11 pieces' ? 'selected' : '' }}>11 pieces</option>
                                        <option value="12 pieces" {{ $vente->nbrepieces == '12 pieces' ? 'selected' : '' }}>12 pieces</option>
                                        <option value="13 pieces" {{ $vente->nbrepieces == '13 pieces' ? 'selected' : '' }}>13 pieces</option>
                                        <option value="14 pieces" {{ $vente->nbrepieces == '14 pieces' ? 'selected' : '' }}>14 pieces</option>
                                        <option value="15 pieces" {{ $vente->nbrepieces == '15 pieces' ? 'selected' : '' }}>15 pieces</option>
                                        <option value="16 pieces" {{ $vente->nbrepieces == '16 pieces' ? 'selected' : '' }}>16 pieces</option>
                                        <option value="17 pieces" {{ $vente->nbrepieces == '17 pieces' ? 'selected' : '' }}>17 pieces</option>
                                        <option value="18 pieces" {{ $vente->nbrepieces == '18 pieces' ? 'selected' : '' }}>18 pieces</option>
                                        <option value="19 pieces" {{ $vente->nbrepieces == '19 pieces' ? 'selected' : '' }}>19 pieces</option>
                                        <option value="20 pieces" {{ $vente->nbrepieces == '20 pieces' ? 'selected' : '' }}>20 pieces</option>
                                    </select>
                                </div>
                                <div class="col-md-6" id="documents-container">
                                    <fieldset>
                                        <legend style="font-size: 14px; font-weight: normal;">Documents disponibles</legend>
                                        {{-- @php
                                            $documents = explode(',', $vente->documents); // Séparer les documents stockés dans la base
                                        @endphp --}}
                                         @php
                                            $documents = json_decode($vente->documents);
                                        @endphp
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" name="documents[]" id="inlineCheckbox1" value="ACD" {{ in_array('ACD', $documents) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="inlineCheckbox1">ACD</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" name="documents[]" id="inlineCheckbox2" value="ADU" {{ in_array('ADU', $documents) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="inlineCheckbox2">ADU</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" name="documents[]" id="inlineCheckbox2" value="Approbation" {{ in_array('Approbation', $documents) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="approbation">Approbation</label>
                                        </div>
                                    </fieldset>
                                </div>
                            </div>
                    
                            <div class="mb-3">
                                <label for="content" class="form-label">Description</label>
                                <div id="editor" style="height: 300px;">{!! old('content', $vente->content) !!}</div>
                                <input type="hidden" name="content" id="content" value="{{ old('content', $vente->content) }}">
                                @error('content')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-secondary">Mettre à jour</button>
                        </form>

                    </div> <!-- end card-body-->
                </div> <!-- end card-->
            </div> <!-- end col-->
        </div>
        <!-- end row -->

    </div> <!-- container -->

    <script>
        // Fonction pour mettre à jour l'affichage des champs en fonction du type de bien sélectionné
        document.getElementById('typebien').addEventListener('change', function() {
            var typeBien = this.value;
            
            // Masquer/afficher le champ 'Nbre de pièces' pour "maison"
            if (typeBien === 'maison') {
                document.getElementById('nbrepieces-container').style.display = 'block';
                document.getElementById('documents-container').style.display = 'none';
            } else if (typeBien === 'terrain') {
                document.getElementById('nbrepieces-container').style.display = 'none';
                document.getElementById('documents-container').style.display = 'block';
            }
        });
    
        // Initialisation du script pour l'état par défaut
        window.addEventListener('load', function() {
            var typeBien = document.getElementById('typebien').value;
            if (typeBien === 'maison') {
                document.getElementById('nbrepieces-container').style.display = 'block';
                document.getElementById('documents-container').style.display = 'none';
            } else if (typeBien === 'terrain') {
                document.getElementById('nbrepieces-container').style.display = 'none';
                document.getElementById('documents-container').style.display = 'block';
            }
        });
    </script>

@endsection