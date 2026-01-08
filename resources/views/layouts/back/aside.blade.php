<aside class="main-sidebar"> 
    <!-- sidebar: style can be found in sidebar.less -->
    <div class="sidebar"> 

    <!-- sidebar menu: : style can be found in sidebar.less -->
    <ul class="sidebar-menu" data-widget="tree">
        <li class="header">DASHBOARD</li>
        <li><a href="{{ route('dashboard') }}"><i class="fa fa-briefcase"></i> <span>Tableau de bord</span></a></li>

        <li class="treeview"><a href="#"> <i class="fa fa-bullseye"></i> <span>Produits</span> <span class="pull-right-container"> <i class="fa fa-angle-left pull-right"></i> </span>
            <ul class="treeview-menu">
                <li><a href="{{ route('products.create') }}">Ajouter</a></li>
                <li><a href="{{ route('products.index') }}">Liste</a></li>
            </ul>
        </li>
        
        {{-- <li><a href="{{ route('produit.liste') }}"><i class="fa fa-briefcase"></i> <span>Produits</span></a></li> --}}
        <li><a href="{{ route('message.liste') }}"><i class="fa fa-briefcase"></i> <span>Messages</span></a></li>
        {{-- <li class="treeview"><a href="{{ route('user.liste') }}"> <i class="fa fa-user"></i> <span>Administrateurs</span> <span class="pull-right-container"> <i class="fa fa-angle-left pull-right"></i> </span>
            <ul class="treeview-menu"> 
                <li><a href="{{ route('register') }}">Ajouter</a></li>
                <li><a href="">Liste</a></li> 
            </ul>
        </li> --}}
        
    </ul>
    </div>
    <!-- /.sidebar --> 
</aside>