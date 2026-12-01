<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <a class="navbar-brand" href="{{ route('hm') }}">Mon site</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('hm') ? 'active bg-primary text-white' : '' }}"
                        href="{{ route('hm') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('abt') ? 'active bg-primary text-white' : '' }}"
                        href="{{ route('abt') }}">About-us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('users') ? 'active bg-primary text-white' : '' }}"
                        href="{{ route('users') }}">Users</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('products') || request()->routeIs('product') ? 'active bg-primary text-white' : '' }}"
                        href="{{ route('products') }}">Products</a>
                </li>

            </ul>
        </div>
    </div>
</nav>
