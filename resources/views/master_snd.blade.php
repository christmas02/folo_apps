<!doctype html>
<html lang="en">


<!-- Mirrored from quomodosoft.com/html/appie/assets/appie-demo/index-1.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 27 Sep 2021 19:40:05 GMT -->
<head>
   
    <!--====== Required meta tags ======-->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <!--====== Title ======-->
    <title> </title>
    
    <!--====== Favicon Icon ======-->
    <link rel="shortcut icon" href="{{asset('/assets/images/favicon.png')}}" type="image/png">

    <!--====== Bootstrap css ======-->
    <link rel="stylesheet" href="{{asset('/assets/css/bootstrap.min.css')}}">
    
    <!--====== Fontawesome css ======-->
    <link rel="stylesheet" href="{{asset('/assets/css/font-awesome.min.css')}}">
    
    <!--====== Magnific Popup css ======-->
    <link rel="stylesheet" href="{{asset('/assets/css/animate.min.css')}}">
    
    <!--====== Magnific Popup css ======-->
    <link rel="stylesheet" href="{{asset('/assets/css/magnific-popup.css')}}">
    
    <!--====== Slick css ======-->
    <link rel="stylesheet" href="{{asset('/assets/css/slick.css')}}">
    
    <!--====== Default css ======-->
    <link rel="stylesheet" href="{{asset('/assets/css/custom-animation.css')}}">
    <link rel="stylesheet" href="{{asset('/assets/css/default.css')}}">
    
    <!--====== Style css ======-->
    <link rel="stylesheet" href="{{asset('/assets/css/style.css')}}">
  
  
</head>

<body>    

    <!--====== PRELOADER PART START ======-->

    <!--====== PRELOADER PART ENDS ======-->

    <!--====== OFFCANVAS MENU PART START ======-->

    <div class="off_canvars_overlay">
                
    </div>
    <div class="offcanvas_menu">
       
    </div>

    <!--====== OFFCANVAS MENU PART ENDS ======-->
   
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
                       
                    </div>
                </div>
            </div>
        </div>
    </header>
    
    <!--====== PART ENDS ======-->

@yield('content') 

    <!--====== APPIE FOOTER PART START ======-->
    
 
    
    <!--====== APPIE FOOTER PART ENDS ======-->


    <!--====== APPIE BACK TO TOP PART ENDS ======-->
    <div class="back-to-top">
        <a href="#"><i class="fal fa-arrow-up"></i></a>
    </div>
    <!--====== APPIE BACK TO TOP PART ENDS ======-->

        <!-- large modal -->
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
                    <h3 class="heading">{{ Session::get('success') }}</h3>
                    <br>
                    <br><br>
                </div>
            </div>
        <!--/.Content-->
        </div>
    </div>

        <!-- large modal -->
        <div class="modal fade" id="errorModal" tabindex="-1" role="dialog" aria-labelledby="basicModal" aria-hidden="true" style="border-radius: 40px;">
        <div class="modal-dialog modal-lg modal-confirm">
         <!--Content-->
            <div class="modal-content text-center">
            <!--Header-->
            <!--<div class="modal-header d-flex justify-content-center">
                
            </div>-->
            <!--Body-->
                <div class="modal-body">
                    <i class="fas fa-times-circle fa-7x animated rotateIn mb-4"  style="color:red"></i>
                    <h3 class="heading">{{ Session::get('error') }}</h3>
                    <br>
                    <br><br>
                </div>
            </div>
        <!--/.Content-->
        </div>
    </div>



    
    
    
    
    
    <!--====== jquery js ======-->
    <script src="{{asset('/assets/js/vendor/modernizr-3.6.0.min.js')}}"></script>
    <script src="{{asset('/assets/js/vendor/jquery-1.12.4.min.js')}}"></script>

    <!--====== Bootstrap js ======-->
    <script src="{{asset('/assets/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('/assets/js/popper.min.js')}}"></script>
    
    <!--====== wow js ======-->
    <script src="{{asset('/assets/js/wow.js')}}"></script>
    
    <!--====== Slick js ======-->
    <script src="{{asset('/assets/js/jquery.counterup.min.js')}}"></script>
    <script src="{{asset('/assets/js/waypoints.min.js')}}"></script>

    <!--====== TweenMax js ======-->
    <script src="{{asset('/assets/js/TweenMax.min.js')}}"></script>
    
    <!--====== Slick js ======-->
    <script src="{{asset('/assets/js/slick.min.js')}}"></script>
    
    <!--====== Magnific Popup js ======-->
    <script src="{{asset('/assets/js/jquery.magnific-popup.min.js')}}"></script>
    
    <!--====== Main js ======-->
    <script src="{{asset('/assets/js/main.js')}}"></script>

    @if(Session::has('success'))
    <script>
        $( document ).ready(function() {
        $('#confModal').modal('show');
        setTimeout(function() { $('#confModal').modal('hide'); }, 5000);
    });

    </script>
    @elseif(Session::has('error'))

    <script>
        $( document ).ready(function() {
        $('#errorModal').modal('show');
        setTimeout(function() { $('#errorModal').modal('hide'); }, 5000);
    });

    </script>

    @endif

</body>


<!-- Mirrored from quomodosoft.com/html/appie/assets/appie-demo/index-1.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 27 Sep 2021 19:40:28 GMT -->
</html>
