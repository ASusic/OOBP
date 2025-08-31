




<nav>


<div class="container-fluid bg-dark py-3 px-lg-5 d-none d-lg-block">
        <div class="row">
            <div class="col-md-6 text-center text-lg-left mb-2 mb-lg-0">
                <div class="d-inline-flex align-items-center">
                    <a class="text-body pr-3" href=""><i class="fa fa-phone-alt mr-2"></i>+387 61 111 111</a>
                    <span class="text-body">|</span>
                    <a class="text-body px-3" href=""><i class="fa fa-envelope mr-2"></i>info@tfbcars.com</a>
                </div>
            </div>
           
       


        </div>
    </div>




 <div class="container-fluid position-relative nav-bar p-0">
        <div class="position-relative px-lg-7" style="z-index: 9;">
            <nav class="navbar navbar-expand-lg bg-secondary navbar-dark py-3 py-lg-0 pl-3 pl-lg-5">
                <a href="" class="navbar-brand">
                    <h1 class="text-uppercase text-primary mb-1">TFB CARS</h1>
                </a>
                <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-between px-3" id="navbarCollapse">
                    <div class="navbar-nav ml-auto py-0">


                    <div class="collapse navbar-collapse justify-content-between px-3" id="navbarCollapse">
                    <a href="{{ route('home') }}"
   class="nav-item nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
  Početna
</a>

<a href="{{ route('o-nama') }}"
   class="nav-item nav-link {{ request()->routeIs('o-nama') ? 'active' : '' }}">
  O nama
</a>

<a href="{{ route('korisnik.auta.index') }}"
   class="nav-item nav-link {{ request()->routeIs('korisnik.auta.*') ? 'active' : '' }}">
  Naša auta
</a>

<a href="{{ route('recenzije.public') }}"
   class="nav-item nav-link {{ request()->is('recenzije*') ? 'active' : '' }}">
  Recenzije
</a>

<a href="{{ route('kontakt') }}"
   class="nav-item nav-link {{ request()->routeIs('kontakt') ? 'active' : '' }}">
  Kontakt/upit
</a>

                </div>



</div>

                    
   @auth
    <div class="dropdown d-inline">
        <button class="btn btn-primary dropdown-toggle" type="button" id="userMenu" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-user-circle me-1"></i> {{ Auth::user()->ime }}
        </button>
        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userMenu">
            @if(Auth::user()->is_admin)
                <h6 class="dropdown-header">Admin opcije</h6>
                <a class="dropdown-item" href="{{ route('admin.auta.index') }}">
                    <i class="fas fa-car me-1"></i> Sva vozila
                </a>
                <a class="dropdown-item" href="{{ route('admin.rezervacije.index') }}">
                    <i class="fas fa-calendar-check me-1"></i> Sve rezervacije
                </a>
                <a class="dropdown-item" href="{{ route('admin.poruke.index') }}">
                    <i class="fas fa-envelope me-1"></i> Poruke korisnika
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="{{ route('admin.auta.create') }}">
                    <i class="fas fa-plus-circle me-1"></i> Dodaj vozilo
                </a>
                <a class="dropdown-item" href="{{ route('kategorija.create') }}">
                    <i class="fas fa-tag me-1"></i> Dodaj kategoriju
                </a>
                
            @else
                @php
                    $imaOdobreneRezervacije = auth()->user()->rezervacije()
                        ->where('status', 'odobreno')
                        ->whereDoesntHave('recenzija')
                        ->exists();
                @endphp
                
                <h6 class="dropdown-header">Moji podaci</h6>
                <a class="dropdown-item" href="{{ route('korisnik.rezervacije.index') }}">
                    <i class="fas fa-calendar-alt me-1"></i> Moje rezervacije
                </a>
                
                @php
    $odobreneRezervacije = auth()->user()->rezervacije()
        ->where('status', 'odobreno')
        ->whereDoesntHave('recenzija')
        ->with('auto')
        ->get();
@endphp

@if($odobreneRezervacije->isNotEmpty())
    <h6 class="dropdown-header">Ostavi recenziju</h6>
    @foreach($odobreneRezervacije as $rezervacija)
        <a class="dropdown-item" href="{{ route('recenzije.create', $rezervacija->id) }}">
            <i class="fas fa-star me-1"></i> {{ $rezervacija->auto->naziv ?? 'Vozilo' }}
        </a>
    @endforeach
@endif

                
                <a class="dropdown-item" href="{{ route('moje-recenzije') }}">
                    <i class="fas fa-list me-1"></i> Moje recenzije
                </a>
                <a class="dropdown-item" href="{{ route('korisnik.poruke') }}">
                    <i class="fas fa-comments me-1"></i> Moje poruke
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="{{ route('korisnik.auta.index') }}">
                    <i class="fas fa-search me-1"></i> Pronađi vozilo
                </a>
            @endif
            
            <div class="dropdown-divider"></div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item text-danger">
                    <i class="fas fa-sign-out-alt me-1"></i> Odjavi se
                </button>
            </form>
        </div>
    </div>
@else
    <a href="{{ route('login') }}" class="btn btn-primary mx-2">
        <i class="fas fa-sign-in-alt me-1"></i> Prijavi se
    </a>
    <a href="{{ route('register') }}" class="btn btn-outline-primary mx-2">
        <i class="fas fa-user-plus me-1"></i> Registruj se
    </a>
@endauth


                    </div>
                </div>
            </nav>
        </div>
    </div>
    

</nav>
