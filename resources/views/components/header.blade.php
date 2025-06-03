<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">

        <a class="navbar-brand text-white fw-bold" href="/">Ma Bibliothèque</a>


        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link text-white" href="/">Accueil</a>
                </li>
                @if($admin ==="admin")
                <li class="nav-item">
                    <a class="nav-link text-white" href="/books">Livres</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="/users">Utilisateurs</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="/loans">Prêts</a>
                </li>

                @endif
                <li class="nav-item">
                    <a class="nav-link text-white" href="/about">À propos</a>
                </li>
            </ul>



            <ul class="navbar-nav ms-auto">
                @auth

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                @method('delete')
                                <button type="submit" class="dropdown-item text-danger">Déconnexion</button>
                            </form>
                        </li>
                    </ul>
                </li>
                @endauth

                @guest

                <li class="nav-item">
                    <a class="nav-link text-white" href="/login">Connexion</a>
                </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>