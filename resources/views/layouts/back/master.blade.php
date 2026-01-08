<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>SimePeinture Admin - Tableau de bord</title>
        <!-- Tell the browser to be responsive to screen width -->
        <meta name="viewport" content="width=device-width, minimum-scale=1, maximum-scale=1" />

        <!-- v4.0.0-alpha.6 -->
        <link rel="stylesheet" href="{{ url('assets/backend/bootstrap/css/bootstrap.min.css') }}">

        <!-- Google Font -->
        <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" rel="stylesheet">

        <!-- Theme style -->
        <link rel="stylesheet" href="{{ url('assets/backend/css/style.css') }}">
        <link rel="stylesheet" href="{{ url('assets/backend/css/font-awesome/css/font-awesome.min.css') }}">
        <link rel="stylesheet" href="{{ url('assets/backend/css/et-line-font/et-line-font.css') }}">
        <link rel="stylesheet" href="{{ url('assets/backend/css/themify-icons/themify-icons.css') }}">

        <!-- Chartist CSS -->
        <link rel="stylesheet" href="{{ url('assets/backend/plugins/chartist-js/chartist.min.css') }}">
        <link rel="stylesheet" href="{{ url('assets/backend/plugins/chartist-js/chartist-init.css') }}">
        <link rel="stylesheet" href="{{ url('assets/backend/plugins/chartist-js/chartist-plugin-tooltip.css') }}">
        
        {{-- <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/45.0.0/ckeditor5.css"> --}}

    </head>

    <body class="hold-transition skin-blue sidebar-mini">
        <div class="wrapper boxed-wrapper">
            @include("layouts.back.header")
            <!-- Left side column. contains the logo and sidebar -->
            @include("layouts.back.aside")

            @yield('content')

            <!-- /.content-wrapper -->
            <footer class="main-footer">
                <div class="pull-right hidden-xs">Version 1.2</div>
                Copyright © 2024 SimePeintureCi. Tous droits réservés.
            </footer>
        </div>
        <!-- ./wrapper --> 

        <!-- jQuery 3 --> 
        <script src="{{ url('assets/backend/js/jquery.min.js') }}"></script> 

        <!-- v4.0.0-alpha.6 --> 
        <script src="{{ url('assets/backend/bootstrap/js/bootstrap.min.js') }}"></script> 

        <!-- template --> 
        <script src="{{ url('assets/backend/js/niche.js') }}"></script> 

        <!-- Chartjs JavaScript --> 
        <script src="{{ url('assets/backend/plugins/chartjs/chart.min.js') }}"></script>
        <script src="{{ url('assets/backend/plugins/chartjs/chart-int.js') }}"></script>

        <!-- Chartist JavaScript --> 
        <script src="{{ url('assets/backend/plugins/chartist-js/chartist.min.js') }}"></script> 
        <script src="{{ url('assets/backend/plugins/chartist-js/chartist-plugin-tooltip.js') }}"></script> 
        <script src="{{ url('assets/backend/plugins/functions/chartist-init.js') }}"></script>
    
    </body>
</html>
