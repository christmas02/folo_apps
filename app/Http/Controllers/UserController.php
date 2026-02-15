<?php

namespace App\Http\Controllers;

use App\Notifications\RegisteredUser;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class UserController extends Controller
{
    //
    public function saveProfil(Request $request){
        try {
            //code...
            //dd($request->all());
            $id = $request->id;
            $name = $request->name;
            $email = $request->email;
            $phone = $request->phone;


            User::where('id',$id)
            ->update([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
            ]);


            return redirect()->back()->with('success', "Opération éffectué avec succès.");

        } catch (\Throwable $th) {
           //dd($th);
            return redirect()->back()->with('danger', 'Error.'.$th);
        }
    }

    public function savePassword(Request $request){
        try {
            //code...
            //dd($request->all());

            $id = $request->id;
            $password = $request->password;
            $password_confirmation = $request->password_confirmation;


            if($password == $password_confirmation){

                User::where('id',$id)
                ->update([
                    'password' => bcrypt($password),
                ]);

            }else{
                return redirect()->back()->with('danger', 'Echec .');
            }

            return redirect()->back()->with('success', "Opération éffectué avec succès.");

        } catch (\Throwable $th) {
           //dd($th);
            return redirect()->back()->with('danger', 'Error.');
        }
    }


    public function updateImgProfile(Request $request){

        //dd($request->all());

        $id = $request->id;

        $file = $request->file('file');
        $name_img = $file->getClientOriginalName();
        $storage_data = Storage::disk('public')->put($name_img, file_get_contents($file));

        User::where('id',$id)->update(['path_user' => $name_img,]);


    }


    // AUTHENTIFICATION METHODE

    public function login(Request $request)
    {
        try {
            //code...
            //dd($request->all());
            $inputVal = $request->all();

            $this->validate($request, [
                'email' => 'required|email',
                'password' => 'required',
            ]);
            //dd($inputVal);

            if(auth()->attempt(array('email' => $inputVal['email'], 'password' => $inputVal['password']))){

                if(auth()->user()->confirmation_token != null){
                    return redirect('connexion')->with('error','Compte inactif, veiller contacter notre service client, au +225 05 65 12 10 84');
                }else{
                    //dd('admin/marchant');
                    if (auth()->user()->role == "administrateur") {
                        //dd(auth()->user()->role);
                        return redirect()->route('admin');
                    }elseif(auth()->user()->role == "marchant"){
                        //dd(auth()->user()->role);
                        return redirect()->route('marchant');
                    }else{
                        return redirect()->route('acceuil');
                    }
                }

            }else{
                return redirect('connexion')->with('error','Infromation invalide, veiller contacter notre service client, au +225 05 65 12 10 84');
            }

        } catch (\Throwable $th) {
            //throw $th;
            //dd($th);
            return redirect('connexion')->with('error','Infromation invalide, veiller contacter notre service client, au +225 05 65 12 10 84');
        }

    }


    protected function validator(array $data)
    {
        //code...
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone' => ['required'],
            'role' => ['required']
        ]);

    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\User
     */
    protected function create(array $data)
    {
        //code...
        return \App\Models\User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
            'confirmation_token'=> Str::random(16)

        ]);

    }


    public function register(Request $request)
    {
        //dd($request['role']);
        $inputValidate = $this->validator($request->all())->validate();
        //dd($inputValidate);
        event(new Registered($user = $this->create($request->all())));
        $user->notify(new RegisteredUser());
        //$this->guard()->login($user);
        if($user){
            return redirect('connexion')->with('success','Votre compte à bien été créer. un lien de confirmation vous a été envoyé à votre adresse email afin de finaliser votre inscription');
        }else{
            //return $this->registered($request, $user)?: redirect($this->redirectPath());
            return redirect('inscription')->with('error','error');
        }
    }

    public function logout()
    {
        Session::flush();
        Auth::logout();
        return redirect('connexion');
    }

    public function confirm($id, $token)
    {
        $user = User::where('id',$id)->where('confirmation_token', $token)->first();
        //dd($id);
        if($user){
            $user->update(['confirmation_token' => null]);
            //$this->guard()->login($user);
            return redirect('connexion')->with('success','votre compte a bien été confirmé');
        }else{
            return redirect('/connexion')->with('error','Ce lien  ne semble plus valide');
        }
    }

}
