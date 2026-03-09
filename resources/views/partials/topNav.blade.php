<nav id="topnav" class="topnav fixed-top">
    <div class="topnav-container">

        <!-- Logo -->
        <a href="{{ route('dashboard') }}" class="topnav-logo">
            <img src="{{ asset('images/logo_gcm.jpeg') }}" alt="SAFRECO GSM">
            <span>MARKET PLACE</span>
        </a>

        <!-- Mobile Toggler -->
        <button class="topnav-toggler" type="button" id="topnavToggler" aria-label="Menu">
            <i class="bi bi-list"></i>
        </button>

        <!-- Collapsible area -->
        <div class="topnav-collapse" id="topnavMenu">

            <!-- Main Navigation -->
            <ul class="topnav-menu">

                <!-- Dashboard -->
                <li class="topnav-item">
                    <a href="{{ route('dashboard') }}"
                       class="topnav-link @if(request()->routeIs('dashboard')) active @endif">
                        <i class="bi bi-grid-1x2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <!-- Ventes -->
                <li class="topnav-item topnav-dropdown-wrap">
                    <a href="#" class="topnav-link topnav-link-dropdown
                        @if(request()->routeIs('gestions_ventes.*') || request()->routeIs('gestions_achats.*')) active @endif">
                        <i class="bi bi-graph-up-arrow"></i>
                        <span>Ventes</span>
                        <i class="bi bi-chevron-down topnav-arrow"></i>
                    </a>
                    <ul class="topnav-sub">
                        <li>
                            <a href="{{ route('gestions_ventes.index') }}" class="topnav-sub-item">
                                <i class="bi bi-receipt"></i>
                                <div>
                                    <span class="item-title">Journal des ventes</span>
                                    <small>Historique des ventes</small>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('gestions_achats.index') }}" class="topnav-sub-item">
                                <i class="bi bi-bag-check"></i>
                                <div>
                                    <span class="item-title">Journal des achats</span>
                                    <small>Historique des achats</small>
                                </div>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Stock -->
                <li class="topnav-item topnav-dropdown-wrap">
                    <a href="#" class="topnav-link topnav-link-dropdown
                        @if(request()->routeIs('gestions_entrees.*') || request()->routeIs('gestions_sorties.*') || request()->routeIs('gestions_transferts.*') || request()->routeIs('gestions_inventaires.*')) active @endif">
                        <i class="bi bi-box-seam"></i>
                        <span>Stock</span>
                        <i class="bi bi-chevron-down topnav-arrow"></i>
                    </a>
                    <ul class="topnav-sub">
                        {{-- <li>
                            <a href="{{ route('gestions_entrees.index') }}" class="topnav-sub-item">
                                <i class="bi bi-box-arrow-in-down"></i>
                                <div>
                                    <span class="item-title">Entrées</span>
                                    <small>Réceptions de marchandise</small>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('gestions_sorties.index') }}" class="topnav-sub-item">
                                <i class="bi bi-box-arrow-up"></i>
                                <div>
                                    <span class="item-title">Sorties</span>
                                    <small>Sorties de marchandise</small>
                                </div>
                            </a>
                        </li> --}}
                        <li>
                            <a href="{{ route('gestions_transferts.index') }}" class="topnav-sub-item">
                                <i class="bi bi-arrow-left-right"></i>
                                <div>
                                    <span class="item-title">Transferts</span>
                                    <small>Entre dépôts</small>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('gestions_inventaires.index') }}" class="topnav-sub-item">
                                <i class="bi bi-clipboard2-check"></i>
                                <div>
                                    <span class="item-title">Inventaire</span>
                                    <small>État du stock</small>
                                </div>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Trésorerie -->
                <li class="topnav-item topnav-dropdown-wrap">
                    <a href="#" class="topnav-link topnav-link-dropdown
                        @if(request()->routeIs('gestions_encaissements.*') || request()->routeIs('gestions_decaissements.*')) active @endif">
                        <i class="bi bi-cash-coin"></i>
                        <span>Trésorerie</span>
                        <i class="bi bi-chevron-down topnav-arrow"></i>
                    </a>
                    <ul class="topnav-sub">
                        <li>
                            <a href="{{ route('gestions_encaissements.index') }}" class="topnav-sub-item">
                                <i class="bi bi-cash-stack"></i>
                                <div>
                                    <span class="item-title">Encaissements</span>
                                    <small>Recettes & rentrées</small>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('gestions_decaissements.index') }}" class="topnav-sub-item">
                                <i class="bi bi-cash"></i>
                                <div>
                                    <span class="item-title">Décaissements</span>
                                    <small>Dépenses & sorties</small>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="topnav-sub-item">
                                <i class="bi bi-bank2"></i>
                                <div>
                                    <span class="item-title">Garantie bancaire</span>
                                    <small>Gestion des garanties</small>
                                </div>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Code Barre -->
                <li class="topnav-item topnav-dropdown-wrap">
                    <a href="#" class="topnav-link topnav-link-dropdown
                        @if(request()->routeIs('articles.article_code_barre')) active @endif">
                        <i class="bi bi-upc-scan"></i>
                        <span>Code Barre</span>
                        <i class="bi bi-chevron-down topnav-arrow"></i>
                    </a>
                    <ul class="topnav-sub">
                        <li>
                            <a href="{{ route('articles.article_code_barre') }}" class="topnav-sub-item">
                                <i class="bi bi-printer"></i>
                                <div>
                                    <span class="item-title">Éditions</span>
                                    <small>Imprimer les codes barres</small>
                                </div>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Configuration -->
                <li class="topnav-item topnav-dropdown-wrap">
                    <a href="#" class="topnav-link topnav-link-dropdown
                        @if(request()->routeIs('entetes.*') || request()->routeIs('gestions_clients.*') || request()->routeIs('gestions_fournisseurs.*') || request()->routeIs('gestions_articles.*') || request()->routeIs('gestions_depots.*') || request()->routeIs('gestions_banques.*') || request()->routeIs('gestions_caisses.*') || request()->routeIs('gestions_utilisateurs.*')) active @endif">
                        <i class="bi bi-sliders"></i>
                        <span>Configuration</span>
                        <i class="bi bi-chevron-down topnav-arrow"></i>
                    </a>
                    <ul class="topnav-sub topnav-sub-wide">
                        <li class="topnav-sub-heading">Entreprise</li>
                        <li>
                            <a href="{{ route('entetes.index') }}" class="topnav-sub-item">
                                <i class="bi bi-building"></i>
                                <div><span class="item-title">Infos société</span></div>
                            </a>
                        </li>
                        <li class="topnav-sub-divider"></li>
                        <li class="topnav-sub-heading">Tiers</li>
                        <li>
                            <a href="{{ route('gestions_clients.index') }}" class="topnav-sub-item">
                                <i class="bi bi-people"></i>
                                <div><span class="item-title">Clients</span></div>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('gestions_fournisseurs.index') }}" class="topnav-sub-item">
                                <i class="bi bi-truck"></i>
                                <div><span class="item-title">Fournisseurs</span></div>
                            </a>
                        </li>
                        <li class="topnav-sub-divider"></li>
                        <li class="topnav-sub-heading">Ressources</li>
                        <li>
                            <a href="{{ route('gestions_articles.index') }}" class="topnav-sub-item">
                                <i class="bi bi-bag"></i>
                                <div><span class="item-title">Articles</span></div>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('gestions_depots.index') }}" class="topnav-sub-item">
                                <i class="bi bi-diagram-3"></i>
                                <div><span class="item-title">Dépôts</span></div>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('gestions_banques.index') }}" class="topnav-sub-item">
                                <i class="bi bi-bank"></i>
                                <div><span class="item-title">Banques</span></div>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('gestions_caisses.index') }}" class="topnav-sub-item">
                                <i class="bi bi-safe"></i>
                                <div><span class="item-title">Caisse</span></div>
                            </a>
                        </li>
                        <li class="topnav-sub-divider"></li>
                        <li>
                            <a href="{{ route('gestions_utilisateurs.index') }}" class="topnav-sub-item">
                                <i class="bi bi-person-circle"></i>
                                <div><span class="item-title">Utilisateurs</span></div>
                            </a>
                        </li>
                    </ul>
                </li>

            </ul><!-- end topnav-menu -->

            <!-- Right Actions -->
            <div class="topnav-actions">

                <!-- Search (desktop) -->
                <div class="topnav-search d-none d-xl-flex">
                    <form class="topnav-search-form" method="GET" action="#">
                        <i class="bi bi-search"></i>
                        <input type="text" name="search" placeholder="Rechercher..." autocomplete="off">
                    </form>
                </div>

                <!-- Search icon (mobile) -->
                <button class="topnav-icon-btn d-xl-none" type="button" id="searchToggle" title="Rechercher">
                    <i class="bi bi-search"></i>
                </button>

                <!-- Notifications -->
                <div class="dropdown">
                    <button class="topnav-icon-btn position-relative" data-bs-toggle="dropdown"
                            data-bs-auto-close="outside" title="Notifications">
                        <i class="bi bi-bell"></i>
                        <span class="notif-dot"></span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end topnav-dropdown-panel notif-panel">
                        <div class="notif-header">
                            <span>Notifications</span>
                            <a href="#" class="notif-clear">Tout lire</a>
                        </div>
                        <div class="notif-body">
                            <a href="#" class="notif-item unread">
                                <div class="notif-icon bg-blue">
                                    <i class="bi bi-check-circle"></i>
                                </div>
                                <div class="notif-content">
                                    <p>Vente enregistrée avec succès</p>
                                    <small>Il y a 5 minutes</small>
                                </div>
                            </a>
                        </div>
                        <div class="notif-footer">
                            <a href="#">Voir toutes les notifications</a>
                        </div>
                    </div>
                </div>

                <!-- User Profile -->
                <div class="dropdown">
                    <button class="topnav-user-btn" data-bs-toggle="dropdown" data-bs-auto-close="outside">
                        <div class="user-avatar">
                            {{ strtoupper(substr(Auth::user()->prenom ?? 'U', 0, 1)) }}
                        </div>
                        <div class="user-info d-none d-lg-block">
                            <span class="user-name">{{ Auth::user()->prenom ?? 'User' }}</span>
                            <small class="user-role">{{ Auth::user()->role ?? 'Utilisateur' }}</small>
                        </div>
                        <i class="bi bi-chevron-down d-none d-lg-inline-block" style="font-size:0.7rem; color:rgba(255,255,255,0.55);"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end topnav-dropdown-panel user-panel">
                        <li class="user-dropdown-header">
                            <div class="user-avatar user-avatar-lg">
                                {{ strtoupper(substr(Auth::user()->prenom ?? 'U', 0, 1)) }}
                            </div>
                            <div>
                                <strong>{{ Auth::user()->nom ?? '' }} {{ Auth::user()->prenom ?? 'User' }}</strong>
                                <small>{{ Auth::user()->role ?? 'Utilisateur' }}</small>
                            </div>
                        </li>
                        <li><hr class="m-0" style="border-color:#e2e8f0;"></li>
                        <li>
                            <a href="{{ route('utilisateurs.profil') }}" class="topnav-sub-item px-3">
                                <i class="bi bi-person"></i>
                                <span class="item-title">Mon Profil</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('parametres') }}" class="topnav-sub-item px-3">
                                <i class="bi bi-gear"></i>
                                <span class="item-title">Paramètres</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('help') }}" class="topnav-sub-item px-3">
                                <i class="bi bi-question-circle"></i>
                                <span class="item-title">Aide & Support</span>
                            </a>
                        </li>
                        <li><hr class="m-0" style="border-color:#e2e8f0;"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="topnav-sub-item logout-btn px-3">
                                    <i class="bi bi-box-arrow-right"></i>
                                    <span class="item-title">Déconnexion</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>

            </div><!-- end topnav-actions -->

        </div><!-- end topnav-collapse -->
    </div><!-- end topnav-container -->

    <!-- Mobile Search Bar -->
    <div class="topnav-mobile-search" id="mobileSearch">
        <form method="GET" action="#">
            <i class="bi bi-search"></i>
            <input type="text" name="search" placeholder="Rechercher articles, clients, fournisseurs..." autocomplete="off">
            <button type="button" id="searchClose"><i class="bi bi-x-lg"></i></button>
        </form>
    </div>
</nav>
