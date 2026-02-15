@extends('master_snd')

@section('content')
   

      <!--====== APPIE PAGE TITLE PART ENDS ======-->

        <!-- Contact Start -->
        <section class="contact-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-2">
                        <div class="contact--info-area">
                            
                           
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="contact-form">
                            <center>
                            <h3> Bienvenus {{ $eventExiste->nom }}</h3>

                            </center><br>
                            
                            <h4>Formulaire d'inscription</h4>
                            <form action="/save/participant" method="POST" class="row">
                            @csrf
                                <div class="col-md-12">
                                    <input type="text" name="nomprenom" value="{{ old('nomprenom') }}" placeholder="Nom et prenom">
                                    <input type="hidden" name="matricule_event"  value="{{ $eventExiste->matricule }}">
                                    @error('nomprenom')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-12">
                                    <select name="sexe" value="{{ old('sexe') }}">
                                        <option value="">Choix du sexe</option>
                                        <option value="Homme">Homme</option>
                                        <option value="Femme">Femme</option>
                                    </select>
                                    @error('sexe')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-12">
                                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Adresse élèctronique">
                                </div>
                                @error('email')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                                <div class="col-md-12">
                                    <input type="number" name="phone" value="{{ old('phone') }}" placeholder="Numero de telephone">
                                </div>
                                @error('phone')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                                <div class="col-md-12">
                                    <input type="number" name="whatsapp" placeholder="Numero whatsapp">
                                </div>
                                <div class="col-md-12">
                                    <input type="text" name="facebook" placeholder="Compte facebook">
                                </div>

                                <div class="col-md-12">
                                    <input type="text" name="instagram" placeholder="Compte instagram">
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="condition-check">
                                       
                                    </div>
                                </div>
                                <div class="col-md-6 text-right">
                                    <input type="submit" value="S'inscrie">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Contact End -->

    <!--====== APPIE FOOTER PART START ======-->


    <!--====== APPIE FOOTER PART START ======-->
  
@endsection