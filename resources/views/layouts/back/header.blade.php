<header class="main-header"> 
    <!-- Logo --> 
    <a href="{{ route('accueil') }}" class="logo blue-bg"> 
    <!-- mini logo for sidebar mini 50x50 pixels --> 
    <span class="logo-mini"><img src="{{ url('assets/frontend/image/favicon.ico') }}" alt=""></span> 
    <!-- logo for regular state and mobile devices --> 
    <span class="logo-lg"><img src="{{ url('assets/frontend/image/favicon.ico') }}" alt=""></span> </a> 
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar blue-bg navbar-static-top"> 
        <!-- Sidebar toggle button-->
        <ul class="nav navbar-nav pull-left">
            <li><a class="sidebar-toggle" data-toggle="push-menu" href=""></a> </li>
        </ul>

        <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
                
            <!-- User Account: style can be found in dropdown.less -->
            <li class="dropdown user user-menu p-ph-res"> <a href="#" class="dropdown-toggle" data-toggle="dropdown"> <span class="hidden-xs">{{ ucwords(Auth::user()->name) }}</span> </a>
                <ul class="dropdown-menu">
                    <li class="user-header">
                        <div class="pull-left user-img"></div>
                        <p class="text-left">{{ ucwords(Auth::user()->name) }} <small>{{ Auth::user()->email}}</small> </p>
                        <div class="view-link text-left"><a href="{{ route('profile.edit') }}">Voir Profil</a> </div>
                    </li>
                    <li role="separator" class="divider"></li>
                    <li>
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fa fa-power-off"></i> Deconnexion</a>

                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </li>
                </ul>
            </li>

            </ul>
        </div>
    </nav>
</header>