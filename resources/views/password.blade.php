@extends('master')

@section('content')
   

      <!--====== APPIE PAGE TITLE PART ENDS ======-->

        <!-- Contact Start -->
        <section class="contact-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-4">
                       
                        @if(Session::has('success'))
                        <div class="alert alert-success">{{ Session::get('success') }}</div>
                        @elseif(Session::has('danger'))
                        <div class="alert alert-danger">{{ Session::get('danger') }}</div>
                        @endif
                        
                            
                     
                    </div>
                    <div class="col-md-8">
                        <div class="contact-form">
                            <h4>Modification du mot de passe</h4>
                            <p></p>
                            <form action="/modification/motPasse" method="POST" class="row">
                            @csrf
 
                                <div class="col-md-12">
                                    <input type="email" name="email" placeholder="Adresse email"  value="{{ old('email') }}" required autocomplete="email">
                                </div>
                                
                                <div class="col-md-6 text-right">
                                    <input type="submit" value="Modification">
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