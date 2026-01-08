@extends("layouts.back.master")

@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper"> 
    <!-- Content Header (Page header) -->
    <div class="content-header sty-one">
        <h1>Produits</h1>
        <ol class="breadcrumb">
            <li><a href="#">Tableau de bord</a></li>
            <li><i class="fa fa-angle-right"></i> Produits</li>
        </ol>
    </div>

    <!-- Main content -->
    <div class="content">
        <div class="info-box">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Image</th>
                            <th scope="col">Nom du produit</th>
                            <th scope="col">Prix du produit</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($produits->isEmpty())
                            <tr>
                                <td colspan="6" class="text-center">Aucun message pour l'instant </td>
                            </tr>
                        @else

                            @foreach($produits as $key => $produit)
                                <tr>
                                    <th scope="row">{{ $key + 1 }}</th>
                                    <td><img src="{{ asset('/' .$produit->imgproduit)}}" alt="" height="50" width="50"></td>
                                    <td>{{ $produit->nomproduit}}</td>
                                    <td>{{ number_format($produit->prixproduit, 0, ',', ' ') }} </td>
                                    <td>
                                        <a href="{{ route('products.edit', $produit->id) }}"><i class="fa fa-edit mx-3"></i></a>  
                                        <form action="{{ route('products.destroy', $produit->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="border: none; background: none; cursor: pointer;"  onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>  
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>


</div>

@endsection