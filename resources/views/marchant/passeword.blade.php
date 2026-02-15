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
                                    <h5><i class="ion-person"></i>Modification du mot de passe</h5>
                                </div>
                                <div class="profile-wrap">
                                    <div class="row">
                                        
                                        <div class="col-md-12">
                                            <div class="my-profile">
                                               
                                                    <form method="POST" action="/save/password" enctype="multipart/form-data">
                                                        @csrf
                                                    
                                                        <input type="" hidden name="id" class="form-control" value="{{ Auth::user()->id }}">
                                                        <div class="item form-group">
                                                            <label for="middle-name" class="col-form-label col-md-3 col-sm-3 label-align">Mot de
                                                                passe</label>
                                                            <div class="col-md-6 col-sm-6 ">
                                                                <input type="password" name="password" class="form-control" value="">
                                                            </div>

                                                        </div>
                                                        <div class="item form-group">
                                                            <label for="middle-name" class="col-form-label col-md-3 col-sm-3 label-align">Confirmation
                                                                mot de passe</label>
                                                            <div class="col-md-6 col-sm-6 ">
                                                                <input type="password" name="password_confirmation" class="form-control" value="">
                                                            </div>
                                                        </div>
                                            
                                                    <button type="submit" class="btn v5">Modification</button>
                                            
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