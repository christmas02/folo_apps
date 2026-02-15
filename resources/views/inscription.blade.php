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
                            <h4>Inscription</h4>
                            <p></p>
                            <form action="authentification/register" method="POST" class="row">
                            @csrf
                                <div class="col-md-12">
                                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Nom et prenom" required>
                                     <input type="hidden" name="role"  value="marchant">
                                     @error('name')
                                        <span class="alert alert-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-md-12">
                                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Adresse élèctronique" required>
                                    @error('email')
                                        <span class="alert alert-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-md-12">
                                    <input type="number" name="phone" value="{{ old('phone') }}" placeholder="Numero de telephone" required>
                                    @error('phone')
                                        <span class="alert alert-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-md-12">
                                    <input type="password" name="password" placeholder="Mot de passe " required>
                                    @error('password')
                                        <span class="alert alert-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-md-12">
                                    <input type="password" name="password_confirmation" placeholder="Confirmation du mot de passe " required>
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