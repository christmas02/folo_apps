<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Participant;
use App\Models\User;
use App\Mail\fotgetPassword;
use Illuminate\Support\Facades\Mail;

class PagesController extends Controller
{
    //

    public function index(){
        return view('index');
    }

    public function connexion(){

        return view('connexion');

    }

    public function inscription(){

        return view('inscription');

    }

    public function evenementFalse(){
        return view('404');
    }

    public function evenementTrue($token_lien){

        $eventExiste = Evenement::where('token_lien', $token_lien)->first();

        if($eventExiste){
            return view('formEvent',compact('eventExiste'));
        }else{
            return view('404');
        }

    }


    public function saveparticipant(Request $request){

        try {
            //code...
            //dd($request->all());

            $validator = Validator::make($request->all(), [
                'nomprenom' => 'required',
                'sexe' => 'required',
                'email' => 'required',
                'phone' => ['required'],
            ]);

            if ($validator->fails()) {
                //dd($validator);
                return back()->withErrors($validator)->withInput();
            }

            $email = $request->get('email');
            $matricule = $request->get('matricule_event');

            $participant = New Participant;

            $participant->nomprenom = $request->get('nomprenom');
            $participant->sexe = $request->get('sexe');
            $participant->phone = $request->get('phone');
            $participant->email =  $email;
            $participant->matricule_event = $matricule;
            $participant->whatsapp = $request->get('whatsapp');
            $participant->facebook = $request->get('facebook');
            $participant->instagram = $request->get('instagram');

            $participantExiste = Participant::where('email', $email)
                                 ->where('matricule_event',$matricule)
                                 ->first();

            if(!$participantExiste){
                $participant->save();
                return redirect()->back()->with('success', 'Opération éffectué avec succès.');

            }else{
                return redirect()->back()->with('error', 'Vous être déjà inscrit pour cet événement.');
            }

        } catch (\Throwable $th) {

            //throw $th;
            dd($th->getMessage());
            /*getMessage()
            getCode()
            getFile()
            getLine()
            getTrace()*/
        }


    }

    public function password(){

        return view('password');

    }

    public function forgetPassword(Request $request){

        try {

            $email = $request->get('email');
            $user_exist = User::where('email', $email)->first();

            //dd($email);
            if(!$user_exist){
                return redirect()->back()->with('danger','Cet Utilisateur ne possede pas de compte  , veillez contacter notre service client');
            }

            $user = User::whereId($user_exist->id)->first();
            $password = time();

            if ($user) {
                $passwords = bcrypt($password);
                $user->password = $passwords;
                $user->save();

                //dd($user);

                $data = [
                    "password" => $password,
                    "name" => $user_exist->name,
                ];

                // communication mail pas defaut
                Mail::to($user_exist->email)->send(new fotgetPassword($data));

                return redirect('/')->with('success','Votre mot de passe a bien été reinitialisé.  Veuiller consultez votre boite mail');

            } else {

                return redirect()->back()->with('danger','Cet Utilisateur ne possede pas de compte  , veillez contacter notre service client');

            }
        } catch (\Throwable $th) {
            //dd($th);
            return redirect()->back()->with('danger', 'Error.' . $th->getMessage());
        }



    }


}
