@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Ostavite recenziju za {{ $rezervacija->auto->marka }}
                        {{ $rezervacija->auto->model }}
                        {{ $rezervacija->auto->godiste }}
                    </h5>
                </div>
                <div class="card-body">
                    <p>
    Prijavljen korisnik ID: {{ auth()->user()->id ?? 'nije prijavljen' }}
</p>


                    <form method="POST" action="{{ route('recenzije.store', $rezervacija) }}">
                        @csrf
                  
                         <!-- Dodajte ovo za debug -->
    <div class="alert alert-info">
        CSRF Token: <code>{{ csrf_token() }}</code>
    </div>
                        <div class="mb-3">
                            <label for="ocjena" class="form-label">Ocjena</label>
                            <select id="ocjena" class="form-select" name="ocjena" required>
                                <option value="" selected disabled>Odaberite ocjenu</option>
                                @for($i = 1; $i <= 5; $i++)
                                    <option value="{{ $i }}">{{ str_repeat('★', $i) }} ({{ $i }})</option>
                                @endfor
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="komentar" class="form-label">Komentar</label>
                            <textarea id="komentar" class="form-control" name="komentar" rows="5" placeholder="Podijelite svoje iskustvo..." required></textarea>
                        </div>
                          <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('korisnik.rezervacije.index') }}" class="btn btn-outline-secondary me-md-2">Odustani</a>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane me-1"></i> Pošalji recenziju</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
