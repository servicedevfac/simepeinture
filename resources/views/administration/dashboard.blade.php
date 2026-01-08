@extends("layouts.back.master")

@section("content")

    <div class="content-wrapper">

        <div class="content-header sty-one">
            <h1>Tableau de bord</h1>
            <ol class="breadcrumb">
                <li>
                    <a href="#">Tableau de bord</a>
                </li>
                <li>
                    <i class="fa fa-angle-right"></i> Tableau de bord
                </li>
            </ol>
        </div>
    
        <!-- Main content -->
        <div class="content"> 
            <div class="row">
                <div class="col-lg-3 col-sm-6 col-xs-12">
                    <div class="info-box bg-aqua">
                        <span class="info-box-icon bg-transparent"><i class="ti-email"></i></span>
                        <div class="info-box-content">
                            <h6 class="info-box-text text-white">Messages</h6>
                            <h1 class="text-white">{{ $totalmessage }}</h1>
                        </div>
                        
                    </div>
                </div>
            </div>
            
            
            <div class="row">
                <div class="col-md-12">
                    <div class="info-box">
                        <h4 class="text-black">Recents Messages Reçus</h4>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Nom & Prenoms</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Telephone</th>
                                        <th scope="col">Crée à</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($derniersmessage->isEmpty())
                                        <tr>
                                            <td colspan="5" class="text-center">Aucun message pour l'instant</td>
                                        </tr>
                                    @else
                                        @foreach($derniersmessage as $key => $message)
                                            <tr>
                                                <th scope="row">{{ $key + 1 }}</th>
                                                <td>{{ $message->nom }} {{ $message->prenom }}</td>
                                                <td>{{ $message->email }}</td>
                                                <td>{{ $message->telephone }}</td>
                                                <td>{{ $message->created_at->locale('fr')->diffForHumans() }}</td>

                                                
                                            </tr>
                                        @endforeach

                                    @endif
                                        
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        <!-- /.content --> 
        </div>
    </div>
    

@endsection
        