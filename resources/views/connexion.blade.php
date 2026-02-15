@extends('master')

@section('content')
   


      <!--====== APPIE PAGE TITLE PART ENDS ======-->

        <!-- Contact Start -->
        <section class="contact-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-4">
                        <div class="contact--info-area">
                            
                        @if(Session::has('success'))
                        <div class="alert alert-success">{{ Session::get('success') }}</div>
                        @elseif(Session::has('error'))
                        <div class="alert alert-danger">{{ Session::get('error') }}</div>
                        @endif
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="contact-form">
                            <h4>Connexion</h4>
                            <p></p>
                            <form action="authentification/login" method="POST" class="row">
                            @csrf
                                <div class="col-md-12">
                                    <input type="email" name="email" value="{{ old('email') }}"  placeholder="Adresse e-mail" required>
                                    
                                </div>
                                @error('email')
                                        <span class="alert alert-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror

                                
                                <div class="col-md-12">
                                    <input type="password" name="password" required placeholder="Mot de passe ">
                          
                                </div>
                                @error('password')
                                        <span class="alert alert-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                               
                                
                                <div class="col-md-6">
                                    <div class="">
                                        <label for="terms-conditions">
                                            Vous avez oubliez votre mot de passe <a href="password">Cliquez ici</a>      
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6 text-right">
                                    <input type="submit" value="Connexion">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Contact End -->

    <!--====== APPIE FOOTER PART START ======-->

 


@endsection