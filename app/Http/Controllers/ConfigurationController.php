<?php

namespace App\Http\Controllers;

use App\Http\Requests\storeController;
use App\Models\Configuration;
use Exception;
use Illuminate\Http\Request;

class ConfigurationController extends Controller
{
    public function index(){
        $allconfigurations = Configuration::latest()->paginate(10);
        return view('config/index', compact('allconfigurations'));
    }

    public function create(){
        return view('config.create');
    }

    public function store(storeController $request){
try{
configuration::create($request->all());

return redirect()->route('configurations')->with('succes_message', 'configuration ajouté');
}catch(Exception $e){
    throw new Exception('Erreur lors de l\'enregistrement de la configurtion');
}
    }

    public function delete(configuration $configuration){
try{
    $configuration->delete();
    return redirect()->route('configurations')->with('success_message', 'Configuration retiré');
}catch(Exception $e){
    throw new Exception('Erreur lors de la configuration');
}
    }
}
