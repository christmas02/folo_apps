<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

use App\Models\Evenement;
use App\Models\Participant;
use App\Models\User;

use PDF;

class adminController extends Controller
{
    //

    public function listparticipant(){
        $listParticipant = Participant::all();
        return $listParticipant;
    }

    public function listevenement(){
        $listEvent = Evenement::all();
        return $listEvent;
    }

    public function listmarchant(){
        $listMarchant = User::where('role','marchant')->get();
        return $listMarchant;
    }

    public function mesEvent($id){
        $Event = Evenement::where('id_user',$id)->get();
        return $Event;
    }


    public function index(){
        //return "hello";
        $listParticipant = $this->listparticipant();
        $listEvent = $this->listevenement();
        $listMarchant = $this->listmarchant();

        $id_user = Auth::user()->id;
        $Event = $this->mesEvent($id_user);

        return view('admin.index',compact('Event','listParticipant','listEvent','listMarchant'));
    }

    public function createListe(){
        return view('admin.createListe');
    }

    public function saveEvent(Request $request){

        try {
            //code...

            $id_user = Auth::user()->id;
            //dd($id_user);

            //dd($request->all());
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'lieu' => 'required',
                'date' => 'required',
                'heure' => ['required'],
                'description' => ['required']

            ]);

            if ($validator->fails()) {
                //dd($validator);
                return back()->withErrors($validator)->withInput();
            }

            $evenement = New Evenement;

            $evenement->id_user = $id_user;
            $evenement->nom = $request->get('name');
            $evenement->matricule = "EVENT".time();
            $evenement->lieu = $request->get('lieu');
            $evenement->date = $request->get('date');
            $evenement->heure = $request->get('heure');
            $evenement->description = $request->get('description');
            $evenement->token_lien = str_replace('/','',bcrypt(str_random(20)));

            $evenement->save();

            return redirect()->route('admin')->with('success', 'Opération éffectué avec succès.');


        } catch (\Throwable $th) {
            //throw $th;
           // dd($th->getMessage());
            /*getMessage()
            getCode()
            getFile()
            getLine()
            getTrace()*/
            dd($th);
            return redirect()->route('admin')->with('error', 'Vous avez une erreur veillée respectée conditions.');
        }

    }

    public function deletLink(Request $request){

        try {
            //code...
            //dd($request->all());

            $matricule = $request->get('matricule');
            $id = $request->get('id');

            $evenement = Evenement::where('id',$id)->where('matricule', $matricule)->first();
            //dd($id);
            if($evenement){
                //dd($evenement);
                $evenement->update(['token_lien' => null]);
                return redirect()->route('admin')->with('success', 'Opération éffectué avec succès.');
            }
        } catch (\Throwable $th) {
            //throw $th;
            //dd($th);
        }

    }

    public function listparticipantPdf($matricule){

        $Listparticipant = Participant::where('matricule_event',$matricule)->get();
        $evenement = Evenement::where('matricule',$matricule)->first();

        $pdf = PDF::loadView('marchant/listpdf', compact('Listparticipant','evenement'));
        //return PDF::loadFile(public_path().'/marchant/listpdf')->stream('download.pdf');
        //return $pdf->download('invoice.pdf');
        //$pdf = App::make('dompdf.wrapper');
        //$pdf->loadHTML('marchant/listpdf');
        return $pdf->setPaper('A4', 'landscape')->stream();
        //return view('marchant/listpdf',compact('Listparticipant'));

    }

    public function profil(){
        return view('admin.profil');
    }

    public function passeword(){
        return view('admin.passeword');
    }
}
