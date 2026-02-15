<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from demo.lion-coders.com/html/listagram/db.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 04 Oct 2021 17:58:17 GMT -->
<!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=UTF-8" /><!-- /Added by HTTrack -->
<head>
    <!-- Metas -->
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="LionCoders" />
    <!-- Links -->
    <link rel="icon" type="image/png" href="#" />
    <!-- google fonts-->
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800" rel="stylesheet">
    <!-- Plugins CSS -->
    <link href="{{asset('/db/css/plugin.css')}}" rel="stylesheet" />
    <!-- Perfect scrollbar CSS-->
    <link href="{{asset('/db/css/perfect-scrollbar.css')}}" rel="stylesheet">
    <!-- style CSS -->
    <link href="{{asset('/db/css/style.css')}}" rel="stylesheet" />
    <!-- Dashboard CSS -->
    <link href="{{asset('/db/css/dashboard.css')}}" rel="stylesheet" />
    <!--color switcher css-->
    <link rel="stylesheet" href="{{asset('/db/css/switcher/skin-aqua.css')}}" media="screen" id="style-colors" />
    <!-- Document Title -->
    <title></title>

</head>

<body>
    <div class="page-wrapper">

        <!--Sidebar Menu Starts-->
        <aside class="menu-sidebar js-right-sidebar d-block d-lg-none">
            <div class="logo">
                <a href="#">
                    <img src="{{asset('/assets/images/logo.png')}}" alt="zetela" />
                </a>
            </div>
            <div class="menu-sidebar__content js-scrollbar2">
                <div class="account-img">
                    <img src="{{asset('/db/images/clients/reviewer-4.png')}}" alt="Steve Austin" />
                </div>
                <h4 class="name">{{ Auth::user()->name }} <br>{{ Auth::user()->role }}</h4>

                <nav class="navbar-sidebar2">
                    <ul class="list-unstyled navbar__list">
                        <li>
                            <a class="active" href="">
                                <i class="ion-ios-gear-outline"></i>Dashboard
                            </a>
                        </li>
                       {{-- <li>
                            <a class="" href="">
                                <i class="ion-ios-gear-outline"></i>Compte marchant
                            </a>
                        </li>
                        <li>
                            <a class="" href="">
                                <i class="ion-ios-gear-outline"></i>Evenements
                            </a>
                        </li>--}}

                    </ul>
                </nav>
            </div>
        </aside>
        <!--Sidebar Menu ends-->

        <!--Dashboard content Wrapper starts-->
        <div class="dash-content-wrap">

            <!-- Top header starts-->
            <header class="db-top-header">
                <div class="container-fluid">
                    <div class="row align-items-center">
                        <div class="col-md-9 col-sm-6 col-4">
                            <div class="site-navbar-wrap v2">
                                <div class="site-navbar">
                                    <div class="row align-items-center">
                                        <nav class="site-navigation float-left">
                                    <div class="container">
                                        <ul class="site-menu js-clone-nav d-none d-lg-block">

                                            <li class="">Compte Administrateur
                                                <a href="#"></a>

                                            </li>

                                        </ul>
                                    </div>
                                </nav>
                                        <div class="d-lg-none sm-right">
                                            <a href="#" class="mobile-bar js-menu-toggle">
                                                <span class="ion-android-menu"></span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="site-mobile-menu">
                                    <div class="site-mobile-menu-header">
                                        <div class="site-mobile-menu-close  js-menu-toggle">
                                            <span class="ion-ios-close-empty"></span>
                                        </div>
                                    </div>
                                    <div class="site-mobile-menu-body"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 col-8">
                            <div class="header-button">

                                <div class="header-button-item js-sidebar-btn">
                                    <img src="{{asset('/db/images/clients/reviewer-4.png')}}" alt="...">
                                    <span>{{ Auth::user()->name }} <i class="ion-arrow-down-b"></i></span>
                                </div>
                                <div class="setting-menu js-right-sidebar d-none d-lg-block">
                                    <div class="account-dropdown__body">

                                        <div class="account-dropdown__item">
                                            <a href="/admin/passeword">
                                                <i class="ion-ios-copy-outline"></i>Mot de passe</a>
                                        </div>

                                        <div class="account-dropdown__item">
                                            <a href="/admin/profil">
                                                <i class="ion-ios-person-outline"></i>Profile</a>
                                        </div>
                                        <div class="account-dropdown__item">
                                            <a class="" href="{{ route('logout') }}"><i class="ion-ios-upload-outline"></i>
                                                    {{ __('Deconnexion') }}
                                            </a>


                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            <!-- Top header ends-->

            @yield('content')


            <!--Dashboard footer starts-->
            <div class="dash-footer">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="copyright">
                                <p>© 2021  .</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--Dashboard footer ends-->
        </div>
        <!--Dashboard content Wrapper ends-->

    </div>

    <div class="modal fade" id="confModal" tabindex="-1" role="dialog" aria-labelledby="basicModal" aria-hidden="true" style="border-radius: 40px;">
        <div class="modal-dialog modal-lg modal-confirm">
                    <!--Content-->
                <div class="modal-content text-center">
                <!--Header-->
                <!--<div class="modal-header d-flex justify-content-center">

                </div>-->
                <!--Body-->
                <div class="modal-body">
                    <i class="fas fa-check-circle fa-7x animated rotateIn mb-4" style="color:green"></i>
                    <br>
                    <h1>{{ Session::get('success') }}</h1>
                    <br><br>
                </div>
                </div>
                <!--/.Content-->
        </div>
    </div>
      <!-- Plugin JS-->
      <script src="{{asset('/db/js/plugin.js')}}"></script>
    <!--Perfect Scrollbar JS-->
    <script src="{{asset('/db/js/perfect-scrollbar.min.js')}}"></script>
    <!-- Main JS-->
    <script src="{{asset('/db/js/main.js')}}"></script>
    <!-- Dashboard JS-->
    <script src="{{asset('/db/js/dashboard.js')}}"></script>

    @if(Session::has('success'))
    <script>
        $( document ).ready(function() {
        $('#confModal').modal('show');
        setTimeout(function() { $('#confModal').modal('hide'); }, 5000);
    });

    </script>
    @endif
</body>


<!-- Mirrored from demo.lion-coders.com/html/listagram/db.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 04 Oct 2021 18:00:08 GMT -->
</html>
