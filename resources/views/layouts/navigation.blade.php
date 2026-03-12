<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="/dashboard">
            RW 02
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link" href="/dashboard">Dashboard</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/admin/posts">Berita</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/admin/services">Layanan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/admin/rw-managers">Pengurus RW</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/admin/rt-managers">Pengurus RT</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/admin/statistics">Statistik</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/admin/flood-alerts">Siaga Banjir</a>
                </li>

            </ul>

            <ul class="navbar-nav">

                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">

                        {{ Auth::user()->name }}

                    </a>

                    <ul class="dropdown-menu">

                        <li>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item">Logout</button>
                            </form>

                        </li>

                    </ul>

                </li>

            </ul>

        </div>

    </div>
</nav>