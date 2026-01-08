@extends("layouts.back.master")

@section('content')

 <!-- Content Wrapper. Contains page content -->
 <div class="content-wrapper"> 
    <!-- Content Header (Page header) -->
    <div class="content-header sty-one">
        <h1>Produits</h1>
        <ol class="breadcrumb">
            <li><a href="#">Accueil</a></li>
            <li><i class="fa fa-angle-right"></i> Produits</li>
        </ol>
    </div>

    <!-- Main content -->
    <div class="content">
        
        <div class="row m-t-3">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header bg-blue">
                        <h5 class="m-b-0">Ajouter un produit</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="nomproduit" class="form-label">Nom du produit</label>
                                    <input type="text" name="nomproduit" class="form-control" value="{{ $product->nomproduit }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="imgproduit" class="form-label">Image du produit</label>
                                    <input type="file" name="imgproduit" class="form-control" >

                                    <!-- Afficher l'image actuelle s'il y en a une -->
                                    @if ($product->imgproduit)
                                        <div>
                                            <img src="{{ asset('/' .$product->imgproduit)}}" alt="Image actuelle" width="100">
                                        </div>
                                    @endif
                                </div>
                            </div>
                    
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="colorproduit" class="form-label">Couleur (code hex)</label>
                                    <input type="color" name="colorproduit" class="form-control" value="{{ $product->colorproduit }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="prixproduit" class="form-label">Prix (FCFA)</label>
                                    <input type="number" name="prixproduit" class="form-control" value="{{ $product->prixproduit }}" required>
                                </div>
                            </div>
                    
                            
                            <fieldset>
                                <legend>Caracteristiques d'application</legend>
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label>Matériel d'application</label>
                                        <input type="text" name="materielapplication" class="form-control" value="{{ $product->materielapplication }}" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label>Dilution</label>
                                        <input type="text" name="dilution" class="form-control" value="{{ $product->dilution }}" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label>Nettoyage du matériel</label>
                                        <input type="text" name="nettoyagemateriel" class="form-control" value="{{ $product->nettoyagemateriel }}" required>
                                    </div>
                                </div>
                            </fieldset>
                            
            
                            <fieldset>
                                <legend>Informations complementaires</legend>
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label>Hygiène et sécurité</label>
                                        <input type="text" name="hygienesecurite" class="form-control" value="{{ $product->hygienesecurite }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label>Conditionnement</label>
                                        <input type="text" name="conditionnement" class="form-control" value="{{ $product->conditionnement }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label>Durée de conservation</label>
                                        <input type="text" name="dureeconservation" class="form-control" value="{{ $product->dureeconservation }}">
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset>
                                <legend>Mise en oeuvre</legend>
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label>Support / Enduit</label>
                                        <input type="text" name="support" class="form-control" value="{{ $product->support }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label>Impression</label>
                                        <input type="text" name="impression" class="form-control" value="{{ $product->impression }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label>Finition</label>
                                        <input type="text" name="finition" class="form-control" value="{{ $product->finition }}">
                                    </div>
                                </div>
                            </fieldset>
                    
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label>Neuf / Anciens</label>
                                    <textarea name="neufanciens" id="neufanciens" class="form-control" rows="2">{!! $product->neufanciens !!}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label>Caractéristiques techniques</label>
                                    <textarea name="caracteristiquetechnique" id="caracteristiquetechnique" class="form-control" rows="2">{!! $product->caracteristiquetechnique !!}</textarea>
                                </div> 
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label>Destination</label>
                                    <textarea name="destination" id="destination" class="form-control" rows="2">{!! $product->destination !!}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label>Particularité</label>
                                    <textarea name="particularite" id="particularite" class="form-control" rows="2">{!! $product->particularite !!}</textarea>
                                </div>
                            </div>
                            
                    
                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                        </form>
                    </div>
                </div>
            </div>
          </div>     
    </div>
</div>


<!-- Place the first <script> tag in your HTML's <head> -->
    <script src="https://cdn.tiny.cloud/1/7jirano1yiimqf8dlzvm5dm0sg20opfp4vr03lb8dc127lq5/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>

    <!-- Place the following <script> and <textarea> tags your HTML's <body> -->
    <script>
      tinymce.init({
        selector: 'textarea',
        plugins: [
          // Core editing features
          'anchor', 'autolink', 'charmap', 'codesample', 'emoticons', 'image', 'link', 'lists', 'media', 'searchreplace', 'table', 'visualblocks', 'wordcount',
          // Your account includes a free trial of TinyMCE premium features
          // Try the most popular premium features until May 13, 2025:
          'checklist', 'mediaembed', 'casechange', 'formatpainter', 'pageembed', 'a11ychecker', 'tinymcespellchecker', 'permanentpen', 'powerpaste', 'advtable', 'advcode', 'editimage', 'advtemplate', 'ai', 'mentions', 'tinycomments', 'tableofcontents', 'footnotes', 'mergetags', 'autocorrect', 'typography', 'inlinecss', 'markdown','importword', 'exportword', 'exportpdf'
        ],
        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
        tinycomments_mode: 'embedded',
        tinycomments_author: 'Author name',
        mergetags_list: [
          { value: 'First.Name', title: 'First Name' },
          { value: 'Email', title: 'Email' },
        ],
        ai_request: (request, respondWith) => respondWith.string(() => Promise.reject('See docs to implement AI Assistant')),
      });
    </script>

@endsection