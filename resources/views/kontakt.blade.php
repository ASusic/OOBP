@extends('layouts.app')

@section('content')
<!-- Info podstranice pocetak  -->
<div class="container-fluid page-header">
        <h1 class="display-3 text-uppercase text-white mb-3">Kontakt</h1>
        <div class="d-inline-flex text-white">
            <h6 class="text-uppercase m-0"><a class="text-white" href="/">Početna</a></h6>
            <h6 class="text-body m-0 px-3">/</h6>
            <h6 class="text-uppercase text-body m-0">Kontakt</h6>
        </div>
    </div>
    <!-- Kraj -->


    <!-- Kontakt pocetak -->
    <div class="container-fluid py-5">
        <div class="container pt-5 pb-3">
            <h1 class="display-4 text-uppercase text-center mb-5">Kontaktirajte nas</h1>
            <div class="row">
                <div class="col-lg-7 mb-2">
                    <div class="contact-form bg-light mb-4" style="padding: 30px;">
                   <form action="{{ route('poruka.store') }}" method="POST">
    @csrf
    <div class="row">
        <div class="col-6 form-group">
            <input type="text" name="ime" class="form-control p-4" placeholder="Ime" required="required">
        </div>
        <div class="col-6 form-group">
            <input type="email" name="email" class="form-control p-4" placeholder="E-mail" required="required">
        </div>
    </div>
    <div class="form-group">
        <input type="text" name="predmet" class="form-control p-4" placeholder="Predmet" required="required">
    </div>
    <div class="form-group">
        <textarea name="poruka" class="form-control py-3 px-4" rows="5" placeholder="Poruka" required="required"></textarea>
    </div>
    <div>
        <button class="btn btn-primary py-3 px-5" type="submit">Pošalji poruku</button>
    </div>
</form>

                    </div>
                </div>
                <div class="col-lg-5 mb-2">
                    <div class="bg-secondary d-flex flex-column justify-content-center px-5 mb-4" style="height: 435px;">
                        <div class="d-flex mb-3">
                            <i class="fa fa-2x fa-map-marker-alt text-primary flex-shrink-0 mr-3"></i>
                            <div class="mt-n1">
                                <h5 class="text-light">Glavna poslovnica</h5>
                                <p>Irfana Ljubijankić, Bihać</p>
                            </div>
                        </div>
                        <div class="d-flex mb-3">
                            <i class="fa fa-2x fa-flip-horizontal fa-phone text-primary flex-shrink-0 mr-3"></i>
                            <div class="mt-n1">
                                <h5 class="text-light">Telefon</h5>
                                <p>037/393-393</p>
                            </div>
                        </div>
                        
                        <div class="d-flex mb-3">
                            <i class="fa fa-2x fa-envelope-open text-primary flex-shrink-0 mr-3"></i>
                            <div class="mt-n1">
                                <h5 class="text-light">Informacije</h5>
                                <p>info@tfbcars.ba</p>
                            </div>
                        </div>
                        <div class="d-flex">
                            <i class="fa fa-2x fa-envelope-open text-primary flex-shrink-0 mr-3"></i>
                            <div class="mt-n1">
                                <h5 class="text-light">Rezervacije</h5>
                                <p class="m-0">rezervacije@tfbcars.ba</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- O nama kraj -->


    


@endsection