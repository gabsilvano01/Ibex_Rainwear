<nav class="navbar-admin">

    <div>

        <h4 class="mb-0 fw-bold">
            @yield('title', 'Dashboard')
        </h4>

        <small class="text-muted">
            Welcome back, {{ Auth::user()->name }}
        </small>

    </div>

    <div class="dropdown">

        <button
            class="btn btn-light border dropdown-toggle"
            data-bs-toggle="dropdown">

            <i class="bi bi-person-circle me-2"></i>

            {{ Auth::user()->name }}

        </button>

        <ul class="dropdown-menu dropdown-menu-end shadow">

            <li>

                <span class="dropdown-item-text">

                    <strong>{{ Auth::user()->name }}</strong><br>

                    <small>{{ Auth::user()->email }}</small>

                </span>

            </li>

            <li>
                <hr class="dropdown-divider">
            </li>

            <li>

                <form method="POST" action="{{ route('logout') }}">

                    @csrf

                    <button class="dropdown-item">

                        <i class="bi bi-box-arrow-right me-2"></i>

                        Logout

                    </button>

                </form>

            </li>

        </ul>

    </div>

</nav>