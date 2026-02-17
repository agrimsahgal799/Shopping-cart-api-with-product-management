<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{route('admin.dashboard')}}">Ecart</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                @if(Auth::check())
                    <li class="nav-item">
                        <a class="nav-link {{request()->routeIs('admin.dashboard') ? 'active' : ''}}" aria-current="page" href="{{route('admin.dashboard')}}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{request()->routeIs('admin.users.*') ? 'active' : ''}}" aria-current="page" href="{{route('admin.users.index')}}">Users</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{request()->routeIs('admin.products.*') ? 'active' : ''}}" aria-current="page" href="{{route('admin.products.index')}}">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{request()->routeIs('admin.orders.*') ? 'active' : ''}}" aria-current="page" href="{{route('admin.orders.index')}}">Orders</a>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link {{request()->routeIs('admin.*') ? 'active' : ''}}" aria-current="page" href="{{route('admin.login')}}">Login</a>
                    </li>
                @endif
            </ul>
        </div>
        @if(Auth::check())
            <a type="button" href="{{ route('admin.logout') }}" class="badge text-bg-danger logout-btn">Logout</a>
        @endif
    </div>
</nav>