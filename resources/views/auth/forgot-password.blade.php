<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0,  maximum-scale=1, user-scalable=no">
    <link rel="stylesheet" href="{{ url('assets/frontend/css/style.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comic+Neue:ital,wght@0,300;0,400;0,700;1,300;1,400;1,700&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <title>Mot de passe oublié | Fee Festiv</title>
    <link rel="icon" type="image/png" sizes="512x515" href="{{ url('assets/frontend/image/favicon.ico') }}">
</head>
<body>
    <div class="containerAdmin">
        <div class="contener">

            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            <a href="{{ url('/') }}"><img src="{{ url('assets/frontend/image/logosime.png')}}" alt="Logo"></a>
            <form method="POST" action="{{ route('password.email') }}">
                
                @csrf
                <input type="email" placeholder="Entrez votre email" name="email" id="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                @error('email')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                
                <button type="submit">Lien de réinitialisation du mot de passe</button>
            </form>
        </div>
    </div>
    
</body>
</html>