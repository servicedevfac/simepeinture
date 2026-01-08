@extends("layouts.back.master")

@section('content')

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
                                <th scope="col">Nom & Prenoms</th>
                                <th scope="col">Email</th>
                                <th scope="col">Telephone</th>
                                <th scope="col">Message</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($messages->isEmpty())
                                <tr>
                                    <td colspan="6" class="text-center">Aucun message pour l'instant </td>
                                </tr>
                            @else

                                @foreach($messages as $key => $message)
                                    <tr>
                                        <th scope="row">{{ $key + 1 }}</th>
                                        <td>{{ $message->nom}} {{ $message->prenom}}</td>
                                        <td>{{ $message->email}}</td>
                                        <td>{{ $message->telephone}}</td>
                                        <td>{{ Str::limit($message->contenu, 40) }}</td>
                                        <td>
                                            <a href="{{ route('message.show', $message->id) }}"><i class="fa fa-eye mx-3"></i></a> 
                                            {{-- <form action="{{ route('message.destroy', $message->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" style="border: none; background: none; cursor: pointer;"  onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce message ?')">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form> --}}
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