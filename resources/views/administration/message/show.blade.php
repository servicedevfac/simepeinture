@extends("layouts.back.master")

@section("content")
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper"> 
        <!-- Content Header (Page header) -->
        <div class="content-header sty-one">
            <h1>Messages</h1>
            <ol class="breadcrumb">
                <li><a href="#">Tableau de bord</a></li>
                <li><i class="fa fa-angle-right"></i> Messages</li>
            </ol>
        </div>

        <!-- Main content -->
        <div class="content">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Message N°{{ $message->id }}</h5>
                        </div>
                        <div class="card-body">
                            <strong>Nom et Prénom:</strong> <span>{{ $message->nom }} {{ $message->prenom }}</span><br><br>
                            <strong>Email:</strong> <span>{{ $message->email}}</span><br><br>
                            <strong>Téléphone:</strong> <span>{{ $message->telephone }}</span><br><br>
                            <strong>Message:</strong> <p>{{ $message->contenu }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>

@endsection