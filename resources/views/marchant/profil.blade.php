@extends('marchant.master')

<?php 

function listparticipant($matricule){
    $listParticipant = App\Participant::where('matricule_event',$matricule)->count();
    return $listParticipant;
}

function totalparticipant(){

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
                                            <li>Mon profil</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--Dashboard breadcrumb ends-->

          

             <!-- Dashboard Content starts-->
             <div class="dash-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-10 offset-md-1">
                            <div class="recent-activity">
                                <div class="act-title">
                                    <h5><i class="ion-person"></i>Profil Details</h5>
                                </div>
                                <div class="profile-wrap">
                                    <div class="row">
                                        <div class="col-md-8 offset-md-2 py-4">
                                            <div class="edit-profile-photo text-center">
                                                <img src="db/images/clients/reviewer-4.png" alt="">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="my-profile">
                                            <form method="POST" class="row" action="/save/profil" enctype="multipart/form-data">
                                                    @csrf
                                                <ul class="db-profile-info" style="width:100%">
                                               
                                                   
                                                    <li>
                                                        <h6>Nom prenom :</h6>
                                                        <input type="" hidden name="id" class="form-control" value="{{ Auth::user()->id }}">
                                                        <span><input type="text" name="name" value="{{ Auth::user()->name }}" style="border:1px solid #fff; width:100%" ></span>
                                                    </li>
                                                    <li>
                                                        <h6>Adresse email :</h6>
                                                        <span><input type="text" name="email" value="{{ Auth::user()->email }}" style="border:1px solid #fff; width:100%" ></span>
                                                    </li>
                                                    <li>
                                                        <h6>Telephone :</h6>
                                                        <span><input type="text" name="phone" value="{{ Auth::user()->phone }}" style="border:1px solid #fff; width:100%" ></span>
                                                    </li>
                                                    
                                                   
                                                   
                                                    <button type="submit" class="btn v5">Modification du profil</button>
             
                                                </form>
                                                </ul>
                                               
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Dashboard Content ends-->



@endsection