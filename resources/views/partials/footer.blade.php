<footer class="bg-secondary text-light mt-5" role="contentinfo" aria-label="Footer">
  <div class="container py-5 px-sm-3 px-md-5">
    <div class="row pt-3 gy-4">
      {{-- Kolona: Kontakt/Brand --}}
      <div class="col-lg-4 col-md-6">
        <h4 class="text-uppercase text-light mb-3">TFB CARS</h4>
        <p class="mb-2">
          <i class="fa fa-map-marker-alt text-white mr-2"></i>
          Irfana Ljubijankić
        </p>
        <p class="mb-2">
          <i class="fa fa-phone-alt text-white mr-2"></i>
          <a href="tel:+38761111111" class="text-white-50">+387 61 111 111</a>
        </p>
        <p class="mb-0">
          <i class="fa fa-envelope text-white mr-2"></i>
          <a href="mailto:info@tfbcars.com" class="text-white-50">info@tfbcars.com</a>
        </p>

        <div class="d-flex align-items-center mt-3">
          <a href="#" class="btn btn-outline-light btn-sm rounded-circle mr-2" aria-label="Facebook">
            <i class="fab fa-facebook-f"></i>
          </a>
          <a href="#" class="btn btn-outline-light btn-sm rounded-circle mr-2" aria-label="Instagram">
            <i class="fab fa-instagram"></i>
          </a>
          <a href="#" class="btn btn-outline-light btn-sm rounded-circle mr-2" aria-label="Twitter">
            <i class="fab fa-twitter"></i>
          </a>
          <a href="#" class="btn btn-outline-light btn-sm rounded-circle" aria-label="YouTube">
            <i class="fab fa-youtube"></i>
          </a>
        </div>
      </div>

      {{-- Kolona: Brzi linkovi --}}
      <div class="col-lg-2 col-md-6">
        <h5 class="text-uppercase text-light mb-3">Brzi linkovi</h5>
        <div class="d-flex flex-column">
          <a class="text-white-50 mb-2" href="{{ route('home') }}">Početna</a>
          <a class="text-white-50 mb-2" href="{{ route('o-nama') }}">O nama</a>
          <a class="text-white-50 mb-2" href="{{ route('korisnik.auta.index') }}">Naša auta</a>
          <a class="text-white-50 mb-2" href="{{ route('recenzije.public') }}">Recenzije</a>
          <a class="text-white-50" href="{{ route('kontakt') }}">Kontakt</a>
        </div>
      </div>

      {{-- Kolona: Radno vrijeme --}}
      <div class="col-lg-3 col-md-6">
        <h5 class="text-uppercase text-light mb-3">Radno vrijeme</h5>
        <ul class="list-unstyled mb-0 text-white-50">
          <li>Pon–Pet: 08:00 – 18:00</li>
          <li>Subota: 09:00 – 14:00</li>
          <li>Nedjelja: Zatvoreno</li>
        </ul>
      </div>

      {{-- Kolona: Mini galerija (zadnja 3 auta) --}}
      <div class="col-lg-3 col-md-6">
        <h5 class="text-uppercase text-light mb-3">Naša auta</h5>

        @php
          // Ako nisi proslijedio $footerAuta iz kontrolera, pokupi 3 najnovija ovdje.
          $footerAuta = $footerAuta
            ?? \App\Models\Auto::select('id','slika','marka','model')->latest('id')->take(3)->get();
        @endphp

        <div class="row mx-n1">
          @forelse($footerAuta as $a)
            <div class="col-4 px-1 mb-2">
              <a href="{{ route('korisnik.auta.show', $a->id) }}" class="d-block" title="{{ $a->marka }} {{ $a->model }}">
                <img class="w-100 rounded" loading="lazy"
                     src="{{ $a->slika ? asset('storage/'.$a->slika) : asset('img/placeholder-car.png') }}"
                     alt="{{ $a->marka }} {{ $a->model }}">
              </a>
            </div>
          @empty
            <div class="col-12 text-white-50 small">Uskoro galerija…</div>
          @endforelse
        </div>
      </div>
    </div>

    <hr class="border-light" style="opacity:.25">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small">
      <div>© {{ now()->year }} TFB CARS. Sva prava zadržana.</div>
      <div class="mt-2 mt-md-0">
        <a href="#" class="text-white-50 mr-3">@ Ahmedin Sušić</a>
      </div>
    </div>
  </div>


  <a href="#" class="btn btn-primary rounded-circle position-fixed" style="right: 16px; bottom: 16px;"
     aria-label="Nazad na vrh">
    <i class="fa fa-arrow-up"></i>
  </a>
</footer>
