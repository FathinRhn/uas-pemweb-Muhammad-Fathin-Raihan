<nav class="navbar navbar-expand-sm bg-orange navbar-dark px-4 rounded-bottom-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('home') }}">learnsanskrit.cc</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navMenu">
            <ul class="navbar-nav">
                @if(Auth::check() && Auth::user()->role === 'admin' && !request()->routeIs('entries.index'))
                    <a class="nav-link" href="{{ route('entries.index') }}">
                        Admin Panel
                    </a>
                @endif

                @if(!request()->routeIs('search.portal'))
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('search.portal') }}">Search Portal</a>
                </li>
                @endif

                @if(!request()->routeIs('history'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('history') }}">History</a>
                    </li>
                @endif
                
                @if(!(request()->routeIs('login') || request()->routeIs('register')))
                    {{-- User Login --}}
                    @auth
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="nav-link btn btn-link" style="color:white;">Logout</button>
                            </form>
                        </li>

                    @else
                        {{-- Belum Login --}}
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Register</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('loginPage') }}">Login</a>
                        </li>
                    @endauth
                @endif

            </ul>
        </div>
    </div>
</nav>
