@extends('marchant.master')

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
                                    <li><a href="#">Dashboard</a></li>
                                    <li>Ajouter un evenement</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
  </div>
  <!--Dashboard breadcrumb ends-->

 <!--Dashboard content starts-->
 <div class="dash-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <form method="POST" action="/marchant/save/evenement" enctype='multipart/form-data'>
                @csrf
                <div class="db-add-list-wrap">
                    <div class="act-title">
                        <h5><i class="ion-ios-location"></i> Formulaire de creation d'évenemnt</h5>
                    </div>
                    <div class="db-add-listing">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nom de l'évenement</label>
                                    <input type="text" name="name" value="{{ old('email') }}" class="form-control filter-input" placeholder="Nom de l'evenement">
                                </div>
                                @error('name')
                                        <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Lieu de l'évenement </label>
                                    <input type="text" value="{{ old('lieu') }}"  name="lieu" class="form-control filter-input" placeholder="Pays, ville commune ou quatier">
                                </div>
                                @error('lieu')
                                        <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                        <label>Date de l'évenement</label>
                                    <input type="date" name="date" class="form-control filter-input" placeholder="">
                                </div>
                                @error('date')
                                        <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Heure de l'évenement</label>
                                    <input type="time" name="heure" class="form-control filter-input" placeholder="Total for 1 room, 2 nights">
                                </div>
                                @error('heure')
                                        <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="list_info">Description de l'évenement</label>
                                        <textarea class="form-control" value="{{ old('description') }}"  name="description" id="list_info" rows="4" placeholder="Description de l'évenement"></textarea>
                                    </div>
                                    @error('description')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="photo-upload">
                                        <input type="submit"  class="btn v8 mar-top-15" value="Engeristrer">
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>
                

                </form>
            
                
                
                
            </div>
        </div>
    </div>
</div>
            <!--Dashboard content ends-->     


@endsection