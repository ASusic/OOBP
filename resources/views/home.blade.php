@extends('layouts.app')

@section('content')



<div class="container-fluid p-0" style="margin-bottom: 90px;">
    <div id="header-carousel" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img class="w-100" src="img/pocetna1v2.jpg" alt="Image">
                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                    <div class="p-3" style="max-width: 900px;">
                        <h4 class="text-white text-uppercase mb-md-3">Iznajmi automobil</h4>
                        <h1 class="display-1 text-white mb-md-4">Najbolja auta u regionu</h1>
                        

                        <a href="{{ route('korisnik.auta.index') }}"
   class="btn btn-primary py-md-3 px-md-5 mt-2 {{ request()->routeIs('korisnik.auta.*') ? 'active' : '' }}">
  Rezerviši sad
</a>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <img class="w-100" src="img/pocetna2.jpg" alt="Image">
                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                    <div class="p-3" style="max-width: 900px;">
                        <h4 class="text-white text-uppercase mb-md-3">Iznajmi automobil</h4>
                        <h1 class="display-1 text-white mb-md-4">Najveći izbor automobila</h1>
                              <a href="{{ route('korisnik.auta.index') }}"
   class="btn btn-primary py-md-3 px-md-5 mt-2 {{ request()->routeIs('korisnik.auta.*') ? 'active' : '' }}">
  Rezerviši sad
</a>
                    </div>
                </div>
            </div>
        </div>
        <a class="carousel-control-prev" href="#header-carousel" data-slide="prev">
            <div class="btn btn-dark" style="width: 45px; height: 45px;">
                <span class="carousel-control-prev-icon mb-n2"></span>
            </div>
        </a>
        <a class="carousel-control-next" href="#header-carousel" data-slide="next">
            <div class="btn btn-dark" style="width: 45px; height: 45px;">
                <span class="carousel-control-next-icon mb-n2"></span>
            </div>
        </a>
    </div>
</div>



<!-- O nama - kratko -->
<div class="container-fluid py-5">
    <div class="container pt-5 pb-3">
        <h1 class="display-4 text-uppercase text-center mb-5">Dobrodošli, Vaš<span class="text-primary"> TFB Cars</span></h1>
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <img class="w-100 mb-4" src="img/4auta.png" alt="">
                <p>Veliki izbor automobila, za sve prigode i terene!</p>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-lg-4 mb-2">
                <div class="d-flex align-items-center bg-light p-4 mb-4" style="height: 150px;">
                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 bg-primary ml-n4 mr-4" style="width: 100px; height: 100px;">
                        <i class="fa fa-2x fa-headset text-secondary"></i>
                    </div>
                    <h4 class="text-uppercase m-0">24/7 dostupni našim klijentima</h4>
                </div>
            </div>
            <div class="col-lg-4 mb-2">
                <div class="d-flex align-items-center bg-secondary p-4 mb-4" style="height: 150px;">
                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 bg-primary ml-n4 mr-4" style="width: 100px; height: 100px;">
                        <i class="fa fa-2x fa-car text-secondary"></i>
                    </div>
                    <h4 class="text-light text-uppercase m-0">Rezervacija auta 24/7/365</h4>
                </div>
            </div>
            <div class="col-lg-4 mb-2">
                <div class="d-flex align-items-center bg-light p-4 mb-4" style="height: 150px;">
                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 bg-primary ml-n4 mr-4" style="width: 100px; height: 100px;">
                        <i class="fa fa-2x fa-map-marker-alt text-secondary"></i>
                    </div>
                    <h4 class="text-uppercase m-0">Na više od 10 lokacija</h4>
                </div>
            </div>
        </div>
    </div>
</div>



<!--  -->
<div class="container-fluid py-5">
  <div class="container pt-5 pb-3">
    <h1 class="display-4 text-uppercase text-center mb-5">Naši automobili</h1>

    @if($auta->isEmpty())
      <div class="row">
        <div class="col-12">
          <div class="alert alert-info text-center">
            Trenutno nema dostupnih vozila.
          </div>
        </div>
      </div>
    @else
      <div class="row">
        @foreach($auta as $auto)
          <div class="col-lg-4 col-md-6 mb-2">
            <div class="rent-item mb-4">
              {{-- Slika (sa fallback-om) --}}
              @php
                  $slika = $auto->slika
                      ? asset('storage/'.$auto->slika)
                      : asset('img/placeholder-car.png'); 
              @endphp
              <img class="img-fluid mb-4" src="{{ $slika }}" alt="{{ $auto->marka }} {{ $auto->model }}">

              <h4 class="text-uppercase mb-2">
                {{ $auto->marka }} {{ $auto->model }}
              </h4>

              <div class="d-flex justify-content-center mb-3 small">
                <div class="px-2">
                  <i class="fa fa-car text-primary mr-1"></i>
                  <span>{{ $auto->godiste }}</span>
                </div>
                <div class="px-2 border-left border-right">
                  <i class="fa fa-cogs text-primary mr-1"></i>
                  <span>MANUAL/AUTO</span> 
                </div>
                <div class="px-2">
                  <i class="fa fa-star text-primary mr-1"></i>
                  @if(!is_null($auto->recenzije_avg_ocjena))
                    <span>{{ number_format($auto->recenzije_avg_ocjena, 1) }}/5</span>
                  @else
                    <span>bez ocjena</span>
                  @endif
                </div>
              </div>

              <div class="d-flex justify-content-between align-items-center">
                <a class="btn btn-outline-primary px-3"
                   href="{{ route('korisnik.auta.show', $auto->id) }}">
                  Detalji
                </a>

                <a class="btn btn-primary px-3"
                   href="{{ route('korisnik.auta.rezervisi', $auto->id) }}">
                  {{ number_format($auto->cijena_po_danu, 2) }} KM/dan
                </a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif

  </div>
</div>


@endsection
