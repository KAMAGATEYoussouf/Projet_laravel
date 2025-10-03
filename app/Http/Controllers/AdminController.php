<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\ResetCodePassword;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\storeAdminResquest;
use App\Http\Requests\updateAdminResquest;
use Illuminate\Support\Facades\Notification;
use App\Http\Requests\submitDefineAccessRequest;
use App\Notifications\SendEmailToAdminAfterRegistretionNotification;

class AdminController extends Controller
{
public function index(){
$admins = User::paginate(10);
    return view('admins/index', compact('admins'));
}

    public function create()
    {
        return view('admins/create');
    }
    public function edit(User $user)
    {
        return view('admin/edit', compact('user'));
    }

    //Enregistrer un admin en BD et envoyer un mail
    public function store(storeAdminResquest $request)
    {

try{
 //Logique de creation de compte

$user = new User();

$user->name = $request->name;
$user->email = $request->email;
$user->password = Hash::make('default');
$user->save();

//Envoyer un mail pour que un utlisateur puisse confirmer son compte

//Envoyer un code par mail pour vérification


if($user){
    try{
        ResetCodePassword::where('email', $user->email)->delete();
        $code = rand(1000, 4000);

        $data = [
            'code'=>$code,
            'email'=>$user->email
        ];

        ResetCodePassword::create($data);

        Notification::route('mail', $user->email)->notify(new SendEmailToAdminAfterRegistretionNotification($code, $user->email));

//Rediriger l'utlilsateur vers URL

      return redirect()->route('administrateurs')->with('success_message', 'Administrateur ajouté');
    }catch(Exception $e){
        dd($e);
        throw new Exception ('Une erreur est survenue lors de l\'envoie de mail');
    }
}

}catch(Exception $e){

    //dd($e);
    throw new Exception ('Une erreur est survenue lors de la création de cet administrateur');
}
    }

    public function update(updateAdminResquest $request, User $user)
    {
        try{
            //Logique de mise à jour du compte
        }catch(Exception $e){
            dd($e);
            throw new Exception ('Une erreur est survenue lors de la mise à jour des informations de l\'utilisateur');
        }
    }

    public function delete(User $user)
    {
      try{

        //Logique de la suppression

        $connectedAdminId = Auth::user()->id;

    if($connectedAdminId != $user->id){
          $user->delete();
          return redirect()->back()->with('success_message', 'L\'administrateur a été rétiré');

        }else{
            return redirect()->back()->with('error_message', 'Vous ne pouvez pas supprimer votre compte administrateur');
        }
        dd();

        //L'admin qui est connecté ne puisse pas supprimer son compte

      }catch(Exception $e){
        dd($e);
        throw new ('Une erreur est survenue lors de la suppression de l\'administrateur');
      }
    }

    public function defineAccess($email){


        $checkUserExist = User::where('email', $email)->first();

        if($checkUserExist){
            return view('auth.validate-account', compact('email'));
        }else{
            //Rediriger sur une route 404
            //return redirect()->route('login');
        }
    }

    public function submitDefineAccess(submitDefineAccessRequest $request){
       try {
        $user = User::where('email', $request->email)->first();
        if($user){
            $user->password = Hash::make($request->password);
            $user->email_verified_at =Carbon::now();
            $user->update();
// si la mise à jour s'est fait correctement du password
        if($user){
          $existingCode =   ResetCodePassword::where('email', $user->email)->count();

          if($existingCode >= 1){
            ResetCodePassword::where('email', $user->email)->delete();

          }
        }


            return redirect()->route('login')->with('success_message', 'Vos accès ont été correctement défini');
        }else{
            //404
        }
       } catch (Exception $e) {
        dd($e);
       }
    }
}
