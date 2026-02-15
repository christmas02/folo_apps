@extends('marchant.master')

<?php
if (!function_exists('listparticipant')) {
    function listparticipant($matricule){
        $listParticipant = App\Models\Participant::where('matricule_event',$matricule)->count();
        return $listParticipant;
    }
}
?>

@section('content')

            <!--Dashboard breadcrumb starts-->
            <div class="dash-breadcrumb">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="dash-breadcrumb-content">
                                <div class="dash-breadcrumb-left">
                                    <div class="breadcrumb-menu text-right sm-left">
                                        <ul>
                                            <li>Dashboard</li>
                                        </ul>
                                    </div>
                                </div>
                                <a class="btn v3" href="/createListe"><i class="ion-plus-round"></i>Creer un évenemnt </a>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="dash-breadcrumb-content">
                                <div class="dash-breadcrumb-left">
                                @if(Session::has('success'))
                                    <div class="alert alert-success">{{ Session::get('success') }}</div>
                                    @elseif(Session::has('error'))
                                    <div class="alert alert-danger">{{ Session::get('error') }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--Dashboard breadcrumb ends-->

            <!-- Dashboard Statistics starts-->
            <div class="statistic-wrap">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-xl-6 col-md-6 col-12">
                            <div class="statistic__item item--green">
                                <h2 class="counter-value">{{ $nbreEvent }}</h2>
                                <span class="desc">Evenement</span>
                                <div class="icon">
                                    <img src="images/dashboard/map-of-roads.png" alt="...">
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6 col-md-6 col-12">
                            <div class="statistic__item item--orange">
                                <h2 class="counter-value">{{ $totalparticipant }}</h2>
                                <span class="desc">Total Participant</span>
                                <div class="icon">
                                    <img src="images/dashboard/review.png" alt="...">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Dashboard Statistics ends-->

             <!-- Dashboard Content starts-->
             <div class="dash-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="recent-activity my-listing">
                                <div class="act-title">
                                    <h5><i class="ion-social-buffer-outline"></i> Liste evenement</h5>
                                </div>

                                <div class="viewd-item-wrap">
                                @if($listEvent)
                                @foreach($listEvent as $item)
                                    <div class="most-viewed-item">
                                        <div class="most-viewed-img">
                                            <a href=""><img src="db/images/single-listing/gallery-6.jpg" alt="..."></a>
                                        </div>
                                        <div class="most-viewed-detail">
                                            <h3><a href="">{{ $item->nom }}</a></h3>
                                            <p class="date">{{ $item->lieu }}, {{ $item->date }}, {{ $item->heure }}</p>
                                            <div class="views">Participant : <span>{{ listparticipant($item->matricule) }}</span></div>
                                        </div>
                                        <div class="listing-button">
                                            <a href="" data-toggle="modal" data-target="#detailevent{{ $item->matricule }}" class="btn v3"><i class="ion-edit"></i> Voir </a>
                                            @if($item->token_lien == null)
                                            <a href="pdf/{{ $item->link_pdf }}" target="_blank" class="btn v2"><i class="ion-edit"></i> Export PDF</a>
                                            <a href="excel/{{ $item->link_excel }}" class="btn v5"><i class="ion-android-delete"></i> Export Excel</a>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                                @endif
                                </div>

                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <!-- Dashboard Content ends-->


            @foreach($listEvent as $item)
            <!-- Modal -->
            <div class="modal fade" id="detailevent{{$item->matricule}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">

                        <div class="modal-body">

                            <h2>{{ $item->nom }} </h2>
                            <h5>Lieu :</h5>
                            <p>{{ $item->lieu }}, {{ $item->date }}, {{ $item->heure }}</p>
                            <h5>Description :</h5>
                            <p>
                               {{ $item->description }}
                            </p>
                            @if( $item->token_lien != null)
                            <h5>Lien :</h5><a href=" https://zetela.net//evenement/{{ $item->token_lien }}" target="_blank"> https://zetela.net/evenement/{{ $item->token_lien }}</a>
                            @endif

                        </div>

                        <div class="modal-footer">
                        @if( $item->token_lien != null)
                            <form method="POST" action="/delet/link" enctype="">
                                @csrf
                               <input type="text" hidden name="matricule" value="{{$item->matricule}}">
                               <input type="text" hidden name="id" value="{{$item->id}}">
                               <button type="submit" class="btn btn-secondary">Cloturez les inscriptions</button>
                            </form>
                        @endif
                        </div>

                    </div>
                </div>
            </div>
            @endforeach

@endsection
