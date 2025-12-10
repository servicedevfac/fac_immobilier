@extends("layouts.back.app")

@section("content")
    
    <!-- Start Content-->
    <div class="container-fluid">
        
        <!-- start page title -->
        <div class="py-3 py-lg-4">
            <div class="row">
                <div class="col-lg-6">
                    <h4 class="page-title mb-0">Ajouter un bien en location</h4>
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

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <a href="{{ route('locations.index') }}" class="btn btn-soft-danger"> Liste des proprietes en Locations</a>
                        <p class="sub-header"></p>

                        <form action="{{ route('locations.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf 

                            <div class="mb-3">
                                <label for="typebien" class="form-label">Type de biens</label>
                                <select name="typebien" id="typebien" class="form-control">
                                    <option selected disabled>Choisir un type de bien </option>
                                    <option value="maison">Maison</option>
                                    <option value="terrain">Terrain</option>
                                </select>
            
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="localisation" class="form-label">Localisation</label>
                                    <input type="text" name="localisation" class="form-control" id="localisation" placeholder="Ajouter une localisation">
                                    @error('localisation')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="imglocation" class="form-label">Image Principale</label>
                                    <input type="file" name="imglocation" class="form-control" id="imglocation">
                                    @error('imglocation')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="prixlocation" class="form-label">Prix</label>
                                    <input type="number" name="prixlocation" class="form-control" id="prixlocation" placeholder="Ajouter le prix">
                                    @error('prixlocation')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="superficie" class="form-label">Superficie</label>
                                    <input type="number" name="superficie" class="form-control" id="superficie" placeholder="Ajouter une superficie">
                                    @error('superficie')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-2">
                                    <label for="mesure_superficie" class="form-label">Mesure</label>
                                    <select class="form-control" name="mesure_superficie" id="mesure_superficie">
                                        <option value="m²">m²</option>
                                        <option value="ha">ha</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="lienmap" class="form-label">Lien maps</label>
                                <input type="text" name="lienmap" class="form-control" id="lienmap" placeholder="Ajouter une lien map">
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
                                </div>
                                <div class="col-md-6">
                                    <label for="lienvideo" class="form-label">Lien video</label>
                                    <input type="url" name="lienvideo" class="form-control" id="lienvideo" placeholder="Ajouter un lien video">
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
                                        <option value="studio">studio</option>
                                        <option value="1 piece">1 piece</option>
                                        <option value="2 pieces">2 pieces</option>
                                        <option value="3 pieces">3 pieces</option>
                                        <option value="4 pieces">4 pieces</option>
                                        <option value="5 pieces">5 pieces</option>
                                        <option value="6 pieces">6 pieces</option>
                                        <option value="7 pieces">7 pieces</option>
                                        <option value="8 pieces">8 pieces</option>
                                        <option value="9 pieces">9 pieces</option>
                                        <option value="10 pieces">10 pieces</option>
                                        <option value="11 pieces">11 pieces</option>
                                        <option value="12 pieces">12 pieces</option>
                                        <option value="13 pieces">13 pieces</option>
                                        <option value="14 pieces">14 pieces</option>
                                        <option value="15 pieces">15 pieces</option>
                                        <option value="16 pieces">16 pieces</option>
                                        <option value="17 pieces">17 pieces</option>
                                        <option value="18 pieces">18 pieces</option>
                                        <option value="19 pieces">19 pieces</option>
                                        <option value="20 pieces">20 pieces</option>
                                    </select>
                                </div>
                                <div class="col-md-6" id="documents-container">
                                    <fieldset>
                                        <legend style="font-size: 14px; font-weight: normal;">Documents disponibles</legend>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" name="documents[]" id="inlineCheckbox1" value="ACD">
                                            <label class="form-check-label" for="inlineCheckbox1">ACD</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" name="documents[]" id="inlineCheckbox2" value="ADU">
                                            <label class="form-check-label" for="inlineCheckbox2">ADU</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" name="documents[]" id="inlineCheckbox2" value="approbation">
                                            <label class="form-check-label" for="approbation">Approbation</label>
                                        </div>
                                    </fieldset>
                                    
                          
                                </div>
                                
                            </div>
                    
                            <div class="mb-3">
                                <label for="content" class="form-label">Description</label>
                                <div id="editor" style="height: 300px;"></div>
                                <input type="hidden" name="content" id="content">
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