@extends('master')

@section('content')
   
    <!--====== PART START ======-->
    
    <header class="appie-header-area appie-sticky">
        <div class="container">
            <div class="header-nav-box">
                <div class="row align-items-center">
                    <div class="col-lg-2 col-md-4 col-sm-5 col-6 order-1 order-sm-1">
                        <div class="appie-logo-box">
                            <a href="#">
                                <img src="assets/images/logo.png" alt="">
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-1 col-sm-1 order-3 order-sm-2">
                        <div class="appie-header-main-menu">
                           
                        </div>
                    </div>
                    <div class="col-lg-4  col-md-7 col-sm-6 col-6 order-2 order-sm-3">
                        <div class="appie-btn-box text-right">
                            <a class="login-btn" href="/connexion"><i class="fal fa-user"></i> Connexion</a>
                            <a class="main-btn ml-30" href="/inscription">Inscription</a>
                            <div class="toggle-btn ml-30 canvas_open d-lg-none d-block">
                                <i class="fa fa-bars"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    
    <!--====== PART ENDS ======-->

    <!--====== APPIE HERO PART START ======-->
    
    <section class="appie-hero-area">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="appie-hero-content">
                        <span>Bienvenue sur Zetela </span>
                        <h3 class="appie-title">Avec Zetela obtenez directement la version pdf ou Excel de la liste de présence.</h3>
                        <p>Vous n’avez plus besoin d’un papier et d’un stylo pour ensuite saisir sur un ordinateur…</p>
                        <ul>
                            <li><a href="#">Commencer</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </section>
    
    <!--====== APPIE HERO PART ENDS ======-->

    <!--====== APPIE SERVICES PART START ======-->
    
    <section class="appie-service-area pt-90 pb-100" id="service">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="appie-section-title text-center">
                        <h3 class="appie-title">Ils ZETELA ?<br></h3>
                        <p>Pourquoi faire compliqué, lorsque c’est bien plus facile et tranquille ?</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="appie-single-service text-center mt-30 wow animated fadeInUp" data-wow-duration="2000ms" data-wow-delay="200ms">
                        <div class="icon">
                            <img src="assets/images/icon/1.png" alt="">
                            <span>1</span>
                        </div>
                        <h4 class="appie-title">PDF</h4>
                        <p>C'est possible d'exporter la liste en PDF</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="appie-single-service text-center mt-30 item-2 wow animated fadeInUp" data-wow-duration="2000ms" data-wow-delay="400ms">
                        <div class="icon">
                            <img src="assets/images/icon/2.png" alt="">
                            <span>2</span>
                        </div>
                        <h4 class="appie-title">Excel</h4>
                        <p>C'est possible d'exporter la liste en fichier Excel</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="appie-single-service text-center mt-30 item-3 wow animated fadeInUp" data-wow-duration="2000ms" data-wow-delay="600ms">
                        <div class="icon">
                            <img src="assets/images/icon/3.png" alt="">
                            <span>3</span>
                        </div>
                        <h4 class="appie-title">CSV</h4>
                        <p>C'est possible d'exporter la liste en CSV</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="appie-single-service text-center mt-30 item-4 wow animated fadeInUp" data-wow-duration="2000ms" data-wow-delay="800ms">
                        <div class="icon">
                            <img src="assets/images/icon/4.png" alt="">
                            <span>4</span>
                        </div>
                        <h4 class="appie-title">ARCHIVES</h4>
                        <p>La liste des participants de vos anciens événements.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!--====== APPIE SERVICES PART ENDS ======-->

    <!--====== APPIE FEATURES PART START ======-->
    
    <section class="appie-features-area pt-100 pb-180" id="features">
        <div class="container">
            <div class="row align-items-center">
                
                <div class="col-lg-12">
                    <div class="tab-content" id="v-pills-tabContent">
                        <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
                            <div class="row align-items-center">
                                <div class="col-lg-2"></div>
                                <div class="col-lg-8">
                                    <div class="appie-features-content wow animated fadeInRight text-center" data-wow-duration="2000ms" data-wow-delay="600ms">
                                        <span></span>
                                        <h3 class="title">ECOLOGIE <br> </h3>
                                        <p>Imaginez le nombre de papiers qui sont utilisé dans le monde pour les listes de présence et qui finissent par simplement polluer la planète.</p>
                                        <a class="main-btn" href="#">Commencer</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
    
    <!--====== APPIE FEATURES PART ENDS ======-->

    <!--====== APPIE TRAFFIC PART START ======-->
    
    
    <!--====== APPIE TRAFFIC PART ENDS ======-->

@endsection